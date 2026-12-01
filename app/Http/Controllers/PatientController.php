<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Examination;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Mengarahkan pasien ke halaman pembuatan kunjungan.
    public function create()
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data pasien tidak ditemukan.');
        }

        return redirect()->route('screening.create', $patient);
    }

    // Menampilkan dashboard dan riwayat antrean pasien.
    public function dashboard(Request $request)
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data pasien tidak ditemukan.');
        }

        // Validasi filter pencarian dan riwayat.
        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
            'status' => [
                'nullable',
                'in:Menunggu,Prioritas medis,Sedang diperiksa,Selesai,Dirujuk',
            ],
            'date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

        $search = $filters['search'] ?? null;
        $status = $filters['status'] ?? null;
        $date = $filters['date'] ?? null;

        // Mengambil seluruh antrean milik pasien.
        $query = Queue::with([
            // Mengurutkan pemeriksaan dari yang terbaru.
            'screening.examinations' => function ($query) {
                $query->latest();
            },
            'screening.examinations.doctor',
            'screening.examinations.specialist',
            'screening.examinations.specialistExamination.specialist',
            'screening.patient',
        ])
            ->whereHas('screening', function ($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            });

        // Filter berdasarkan keluhan utama.
        if ($search) {
            $query->whereHas('screening', function ($query) use ($search) {
                $query->where(
                    'main_complaint',
                    'like',
                    "%{$search}%"
                );
            });
        }

        // Filter berdasarkan status antrean.
        if ($status) {
            $query->where('status', $status);
        }

        // Filter berdasarkan tanggal kunjungan.
        if ($date) {
            $query->whereDate('created_at', $date);
        }

        // Mengambil antrean terbaru terlebih dahulu.
        $queues = $query->latest()->get();

        return view('dashboard.patient', compact(
            'patient',
            'queues',
            'search',
            'status',
            'date'
        ));
    }

    // Menampilkan detail pemeriksaan milik pasien.
    public function showExamination(Examination $examination)
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            abort(403, 'Data pasien tidak ditemukan.');
        }

        // Memastikan pemeriksaan milik pasien yang sedang login.
        $detail = Examination::with([
            'screening.patient',
            'doctor',
            'specialist',
            'specialistExamination.specialist',
        ])
            ->where('id', $examination->id)
            ->whereHas('screening', function ($query) use ($patient) {
                $query->where('patient_id', $patient->id);
            })
            ->firstOrFail();

        return view('patient.examination-detail', compact('detail'));
    }
}
