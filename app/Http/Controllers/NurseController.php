<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NurseController extends Controller
{
    // Dashboard perawat
    public function dashboard()
    {
        // Mengambil antrean yang dibuat hari ini.
        $queues = Queue::whereDate('created_at', today());

        // Menghitung jumlah antrean berdasarkan status.
        $totalQueues = (clone $queues)->count();

        $waitingQueues = (clone $queues)
            ->where('status', 'Menunggu')
            ->count();

        $priorityQueues = (clone $queues)
            ->where('status', 'Prioritas medis')
            ->count();

        $examiningQueues = (clone $queues)
            ->where('status', 'Sedang diperiksa')
            ->count();

        $completedQueues = (clone $queues)
            ->where('status', 'Selesai')
            ->count();

        // Mengambil antrean beserta data skrining dan pasien.
        $queueList = Queue::with('screening.patient')
            ->whereDate('created_at', today())
            ->orderByRaw("
                CASE
                    WHEN status = 'Prioritas medis' THEN 1
                    WHEN status = 'Menunggu' THEN 2
                    WHEN status = 'Sedang diperiksa' THEN 3
                    WHEN status = 'Dirujuk' THEN 4
                    WHEN status = 'Selesai' THEN 5
                    ELSE 6
                END
            ")
            ->orderBy('created_at', 'asc')
            ->get();

        return view('dashboard.nurse', compact(
            'totalQueues',
            'waitingQueues',
            'priorityQueues',
            'examiningQueues',
            'completedQueues',
            'queueList'
        ));
    }

    // Menampilkan seluruh daftar antrean.
    public function index()
    {
        $queues = Queue::with('screening.patient')
            ->orderByRaw("
                CASE
                    WHEN status = 'Prioritas medis' THEN 1
                    WHEN status = 'Menunggu' THEN 2
                    WHEN status = 'Sedang diperiksa' THEN 3
                    WHEN status = 'Dirujuk' THEN 4
                    WHEN status = 'Selesai' THEN 5
                    ELSE 6
                END
            ")
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('nurse.queues', compact('queues'));
    }

    // Mengubah status antrean pasien.
    public function updateStatus(Request $request, Queue $queue)
    {
        // Validasi status yang boleh dipilih perawat.
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Menunggu',
                    'Prioritas medis',
                    'Sedang diperiksa',
                ]),
            ],
        ]);

        // Antrean yang sudah selesai tidak boleh diubah.
        if ($queue->status === 'Selesai') {
            return back()->with(
                'error',
                'Antrean yang sudah selesai tidak dapat diubah.'
            );
        }

        // Antrean yang sudah dirujuk menjadi tanggung jawab dokter spesialis.
        if ($queue->status === 'Dirujuk') {
            return back()->with(
                'error',
                'Antrean yang sudah dirujuk tidak dapat diubah oleh perawat.'
            );
        }

        // Memperbarui status antrean.
        $queue->update([
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('nurse.queues')
            ->with('success', 'Status antrean berhasil diperbarui.');
    }

    // Menampilkan detail skrining pasien.
    public function screening(Queue $queue)
    {
        // Mengambil data skrining dan pasien.
        $queue->load('screening.patient');

        // Memastikan data skrining tersedia.
        if (!$queue->screening || !$queue->screening->patient) {
            abort(404, 'Data skrining atau pasien tidak ditemukan.');
        }

        return view('nurse.screening', compact('queue'));
    }
}
