<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Screening;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScreeningController extends Controller
{
    // Menampilkan formulir skrining.
    public function create(Patient $patient)
    {
        // Memastikan pasien hanya mengakses data miliknya.
        abort_unless($patient->user_id === auth()->id(), 403);

        // Memeriksa apakah pasien masih memiliki antrean aktif.
        if ($this->hasActiveQueue($patient)) {
            return redirect()
                ->route('patient.dashboard')
                ->with(
                    'error',
                    'Anda masih memiliki antrean aktif. Selesaikan kunjungan sebelumnya terlebih dahulu.'
                );
        }

        return view('screening.questions', compact('patient'));
    }

    // Menyimpan hasil skrining dan membuat antrean.
    public function store(Request $request, Patient $patient)
    {
        // Memastikan pasien hanya dapat membuat skrining untuk dirinya.
        abort_unless($patient->user_id === auth()->id(), 403);

        // Memvalidasi jawaban skrining.
        $data = $request->validate([
            'main_complaint' => [
                'required',
                'string',
                'max:1000',
            ],
            'duration' => [
                'required',
                'in:Hari ini,1-3 hari,4-7 hari,Lebih dari 1 minggu',
            ],
            'other_symptoms' => [
                'nullable',
                'array',
            ],
            'other_symptoms.*' => [
                'string',
                'max:80',
            ],
        ]);

        // Mengambil gejala tambahan.
        $symptoms = $data['other_symptoms'] ?? [];

        // Mengidentifikasi gejala yang membutuhkan perhatian segera.
        $urgent = in_array('Sesak napas berat', $symptoms, true)
            || in_array('Nyeri dada berat', $symptoms, true)
            || in_array('Penurunan kesadaran', $symptoms, true);

        // Menentukan kategori prioritas skrining.
        $priority = $urgent ? 'Darurat' : 'Reguler';

        // Membuat ringkasan jawaban skrining.
        $summary = 'Keluhan utama: ' . $data['main_complaint']
            . '. Durasi: ' . $data['duration']
            . '. Gejala lain: '
            . (count($symptoms) > 0
                ? implode(', ', $symptoms)
                : 'Tidak disebutkan')
            . '.';

        // Menyimpan skrining dan antrean dalam satu transaksi.
        $queue = DB::transaction(function () use (
            $patient,
            $data,
            $symptoms,
            $priority,
            $summary,
            $urgent
        ) {
            // Mengunci data pasien agar permintaan antrean
            // dari pasien yang sama tidak diproses bersamaan.
            $lockedPatient = Patient::whereKey($patient->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa ulang antrean aktif di dalam transaksi.
            if ($this->hasActiveQueue($lockedPatient)) {
                throw ValidationException::withMessages([
                    'queue' => 'Anda masih memiliki antrean aktif. Selesaikan kunjungan sebelumnya terlebih dahulu.',
                ]);
            }

            // Menyimpan data skrining.
            $screening = Screening::create([
                'patient_id' => $lockedPatient->id,
                'main_complaint' => $data['main_complaint'],
                'duration' => $data['duration'],
                'other_symptoms' => $symptoms,
                'summary' => $summary,
                'priority' => $priority,
            ]);

            // Menghitung jumlah antrean pada tanggal yang sama.
            $last = Queue::whereDate('created_at', today())
                ->lockForUpdate()
                ->count();

            // Membuat nomor antrean.
            $number = 'A-' . str_pad(
                (string) ($last + 1),
                3,
                '0',
                STR_PAD_LEFT
            );

            // Membuat antrean pasien.
            return Queue::create([
                'screening_id' => $screening->id,
                'number' => $number,

                // Antrean dengan gejala darurat mendapatkan
                // status prioritas medis.
                'status' => $urgent
                    ? 'Prioritas medis'
                    : 'Menunggu',
            ]);
        });

        // Mengarahkan pasien ke halaman detail antrean.
        return redirect()
            ->route('queue.show', $queue)
            ->with('success', 'Skrining berhasil disimpan dan antrean berhasil dibuat.');
    }

    // Memeriksa apakah pasien masih memiliki kunjungan aktif.
    private function hasActiveQueue(Patient $patient): bool
    {
        return Queue::whereHas('screening', function ($query) use ($patient) {
            $query->where('patient_id', $patient->id);
        })
            ->where(function ($query) {

                // Antrean yang masih dalam proses pelayanan.
                $query->whereIn('status', [
                    'Menunggu',
                    'Prioritas medis',
                    'Sedang diperiksa',
                ])

                // Rujukan yang belum memiliki pemeriksaan spesialis.
                ->orWhereHas('screening.examinations', function ($examinationQuery) {
                    $examinationQuery
                        ->where('result', 'Dirujuk')
                        ->whereDoesntHave('specialistExamination');
                });
            })
            ->exists();
    }

    // Menampilkan detail antrean pasien.
    public function queue(Queue $queue)
    {
        // Memuat hubungan antrean, skrining, dan pasien.
        $queue->load('screening.patient');

        // Memastikan data skrining dan pasien tersedia.
        if (!$queue->screening || !$queue->screening->patient) {
            abort(404, 'Data antrean atau pasien tidak ditemukan.');
        }

        // Memastikan antrean benar-benar milik pasien yang login.
        abort_unless(
            $queue->screening->patient->user_id === auth()->id(),
            403
        );

        return view('queue.index', compact('queue'));
    }
}
