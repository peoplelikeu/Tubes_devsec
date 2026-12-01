<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Screening;
use App\Models\Examination;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GeneralDoctorController extends Controller
{
    // Dashboard dokter umum
    public function dashboard()
    {
        // Mengambil antrean yang dibuat hari ini.
        $queues = Queue::whereDate('created_at', today());

        // Menghitung jumlah seluruh antrean hari ini.
        $totalQueues = (clone $queues)->count();

        // Menghitung antrean yang menunggu pemeriksaan.
        $waitingQueues = (clone $queues)
            ->whereIn('status', ['Menunggu', 'Prioritas medis'])
            ->count();

        // Menghitung antrean yang sedang diperiksa.
        $examiningQueues = (clone $queues)
            ->where('status', 'Sedang diperiksa')
            ->count();

        // Menghitung antrean yang sudah selesai.
        $completedQueues = (clone $queues)
            ->where('status', 'Selesai')
            ->count();

        // Mengambil antrean aktif hari ini beserta data pasien.
        $queueList = Queue::with('screening.patient')
            ->whereDate('created_at', today())
            ->whereIn('status', [
                'Menunggu',
                'Prioritas medis',
                'Sedang diperiksa',
            ])
            ->orderByRaw("
                CASE
                    WHEN status = 'Prioritas medis' THEN 1
                    WHEN status = 'Menunggu' THEN 2
                    WHEN status = 'Sedang diperiksa' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('created_at', 'asc')
            ->get();

        // Mengambil lima pemeriksaan terakhir milik dokter yang login.
        $recentExaminations = Examination::with([
            'screening.patient',
            'doctor',
            'specialist',
        ])
            ->where('doctor_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.general-doctor', compact(
            'totalQueues',
            'waitingQueues',
            'examiningQueues',
            'completedQueues',
            'queueList',
            'recentExaminations'
        ));
    }

    // Membuka formulir pemeriksaan pasien.
    public function createExamination(Screening $screening)
    {
        // Memastikan skrining memiliki antrean yang masih aktif.
        $queue = Queue::where('screening_id', $screening->id)
            ->whereIn('status', [
                'Menunggu',
                'Prioritas medis',
                'Sedang diperiksa',
            ])
            ->firstOrFail();

        // Mencegah skrining yang sama diperiksa lebih dari sekali.
        if (Examination::where('screening_id', $screening->id)->exists()) {
            return redirect()
                ->route('general-doctor.dashboard')
                ->with('error', 'Skrining ini sudah memiliki hasil pemeriksaan.');
        }

        // Mengambil data pasien.
        $screening->load('patient');

        if (!$screening->patient) {
            abort(404, 'Data pasien tidak ditemukan.');
        }

        // Mengambil daftar dokter spesialis yang masih aktif.
        $specialists = User::where('role', 'specialist_doctor')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('general-doctor.examination', compact(
            'screening',
            'specialists',
            'queue'
        ));
    }

    // Menyimpan hasil pemeriksaan dokter umum.
    public function storeExamination(Request $request, Screening $screening)
    {
        // Memvalidasi data pemeriksaan dari formulir.
        $validated = $request->validate([
            'examination_notes' => [
                'required',
                'string',
                'max:5000',
            ],
            'diagnosis' => [
                'required',
                'string',
                'max:1000',
            ],
            'treatment' => [
                'required',
                'string',
                'max:5000',
            ],
            'result' => [
                'required',
                Rule::in(['Selesai', 'Dirujuk']),
            ],
            'specialist_id' => [
                'nullable',
                'required_if:result,Dirujuk',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'specialist_doctor')
                        ->where('is_active', true);
                }),
            ],
            'referral_notes' => [
                'nullable',
                'required_if:result,Dirujuk',
                'string',
                'max:5000',
            ],
        ]);

        // Menyimpan pemeriksaan dan memperbarui antrean dalam satu transaksi.
        DB::transaction(function () use ($validated, $screening) {

            // Mengunci antrean agar tidak diproses bersamaan.
            $queue = Queue::where('screening_id', $screening->id)
                ->lockForUpdate()
                ->first();

            // Memastikan antrean masih tersedia dan belum selesai.
            if (
                !$queue ||
                !in_array($queue->status, [
                    'Menunggu',
                    'Prioritas medis',
                    'Sedang diperiksa',
                ], true)
            ) {
                throw ValidationException::withMessages([
                    'screening' => 'Antrean tidak tersedia atau sudah diproses.',
                ]);
            }

            // Mencegah pemeriksaan ganda.
            if (Examination::where('screening_id', $screening->id)->exists()) {
                throw ValidationException::withMessages([
                    'screening' => 'Skrining ini sudah memiliki hasil pemeriksaan.',
                ]);
            }

            // Memastikan dokter spesialis yang dipilih masih aktif.
            if ($validated['result'] === 'Dirujuk') {
                $specialist = User::where('id', $validated['specialist_id'])
                    ->where('role', 'specialist_doctor')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (!$specialist) {
                    throw ValidationException::withMessages([
                        'specialist_id' => 'Dokter spesialis tidak tersedia.',
                    ]);
                }
            }

            // Menyimpan hasil pemeriksaan dokter umum.
            Examination::create([
                'screening_id' => $screening->id,
                'doctor_id' => auth()->id(),

                // Dokter spesialis hanya diisi jika pasien dirujuk.
                'specialist_id' => $validated['result'] === 'Dirujuk'
                    ? $validated['specialist_id']
                    : null,

                'examination_notes' => $validated['examination_notes'],
                'diagnosis' => $validated['diagnosis'],
                'treatment' => $validated['treatment'],
                'result' => $validated['result'],

                // Catatan rujukan hanya disimpan jika pasien dirujuk.
                'referral_notes' => $validated['result'] === 'Dirujuk'
                    ? $validated['referral_notes']
                    : null,
            ]);

            // Memperbarui status antrean sesuai hasil pemeriksaan.
            $queue->update([
                'status' => $validated['result'],
            ]);
        });

        return redirect()
            ->route('general-doctor.history')
            ->with('success', 'Pemeriksaan berhasil disimpan.');
    }

    // Menampilkan riwayat pemeriksaan dokter yang sedang login.
    public function history()
    {
        $examinations = Examination::with([
            'screening.patient',
            'doctor',
            'specialist',
        ])
            ->where('doctor_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('general-doctor.history', compact('examinations'));
    }
}
