<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Examination;
use App\Models\SpecialistExamination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SpecialistDoctorController extends Controller
{
    // Dashboard dokter spesialis.
    public function dashboard()
    {
        // Mengambil seluruh rujukan yang ditujukan kepada dokter login.
        $allReferrals = Examination::with([
            'screening.patient',
            'doctor',
            'specialistExamination.specialist',
        ])
            ->where('result', 'Dirujuk')
            ->where('specialist_id', auth()->id())
            ->latest()
            ->get();

        // Rujukan yang belum memiliki pemeriksaan lanjutan.
        $referrals = $allReferrals->filter(function ($referral) {
            return $referral->specialistExamination === null;
        });

        // Rujukan yang sudah memiliki pemeriksaan lanjutan.
        $completedExaminations = $allReferrals->filter(function ($referral) {
            return $referral->specialistExamination !== null;
        });

        // Mengambil riwayat pemeriksaan dokter spesialis.
        $history = SpecialistExamination::with([
            'specialist',
            'examination.screening.patient',
            'examination.doctor',
        ])
            ->where('specialist_id', auth()->id())
            ->latest()
            ->get();

        // Menghitung jumlah rujukan dan pemeriksaan.
        $totalReferrals = $referrals->count();
        $totalCompleted = $completedExaminations->count();
        $totalHistory = $history->count();

        return view('dashboard.specialist-doctor', compact(
            'referrals',
            'completedExaminations',
            'history',
            'totalReferrals',
            'totalCompleted',
            'totalHistory'
        ));
    }

    // Membuka formulir pemeriksaan lanjutan.
    public function createExamination(Examination $examination)
    {
        // Memastikan rujukan ditujukan kepada dokter yang sedang login.
        $referral = Examination::with([
            'screening.patient',
            'doctor',
            'specialistExamination',
        ])
            ->where('result', 'Dirujuk')
            ->where('specialist_id', auth()->id())
            ->whereDoesntHave('specialistExamination')
            ->findOrFail($examination->id);

        // Memastikan data pasien tersedia.
        if (!$referral->screening || !$referral->screening->patient) {
            abort(404, 'Data pasien tidak ditemukan.');
        }

        return view('specialist-doctor.examination', compact('referral'));
    }

    // Menyimpan hasil pemeriksaan lanjutan.
    public function storeExamination(Request $request, Examination $examination)
    {
        // Memvalidasi data pemeriksaan.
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
                'string',
                'max:5000',
            ],
        ]);

        // Menyimpan pemeriksaan dan menyelesaikan antrean dalam satu transaksi.
        DB::transaction(function () use ($validated, $examination) {

            // Mengunci rujukan agar tidak diproses secara bersamaan.
            $referral = Examination::whereKey($examination->id)
                ->where('result', 'Dirujuk')
                ->where('specialist_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci antrean pasien.
            $queue = Queue::where('screening_id', $referral->screening_id)
                ->lockForUpdate()
                ->first();

            // Memastikan antrean masih berstatus dirujuk.
            if (!$queue || $queue->status !== 'Dirujuk') {
                throw ValidationException::withMessages([
                    'examination' => 'Antrean rujukan tidak tersedia atau sudah diproses.',
                ]);
            }

            // Mencegah pemeriksaan lanjutan ganda.
            if (
                SpecialistExamination::where(
                    'examination_id',
                    $referral->id
                )->exists()
            ) {
                throw ValidationException::withMessages([
                    'examination' => 'Rujukan ini sudah memiliki hasil pemeriksaan lanjutan.',
                ]);
            }

            // Menyimpan hasil pemeriksaan dokter spesialis.
            SpecialistExamination::create([
                'examination_id' => $referral->id,
                'specialist_id' => auth()->id(),
                'examination_notes' => $validated['examination_notes'],
                'diagnosis' => $validated['diagnosis'],
                'treatment' => $validated['treatment'],
                'result' => $validated['result'],
            ]);

            // Mengubah status antrean menjadi selesai.
            $queue->update([
                'status' => 'Selesai',
            ]);
        });

        return redirect()
            ->route('specialist-doctor.dashboard')
            ->with('success', 'Pemeriksaan lanjutan berhasil disimpan.');
    }

    // Menampilkan detail pemeriksaan yang sudah selesai.
    public function showExamination(
        SpecialistExamination $specialistExamination
    ) {
        // Memastikan pemeriksaan milik dokter yang sedang login.
        $detail = SpecialistExamination::with([
            'specialist',
            'examination.screening.patient',
            'examination.doctor',
        ])
            ->where('specialist_id', auth()->id())
            ->findOrFail($specialistExamination->id);

        return view('specialist-doctor.examination-detail', compact('detail'));
    }
}
