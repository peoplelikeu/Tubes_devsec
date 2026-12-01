<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Screening;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScreeningController extends Controller
{
    public function create(Patient $patient)
    {
        return view('screening.questions', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'main_complaint' => ['required', 'string', 'max:1000'],
            'duration' => ['required', 'in:Hari ini,1-3 hari,4-7 hari,Lebih dari 1 minggu'],
            'other_symptoms' => ['nullable', 'array'],
            'other_symptoms.*' => ['string', 'max:80'],
        ]);

        $symptoms = $data['other_symptoms'] ?? [];
        $urgent = in_array('Sesak napas berat', $symptoms) || in_array('Nyeri dada berat', $symptoms) || in_array('Penurunan kesadaran', $symptoms);
        $priority = $urgent ? 'Darurat' : 'Reguler';
        $summary = 'Keluhan utama: '.$data['main_complaint'].'. Durasi: '.$data['duration'].'. Gejala lain: '.(count($symptoms) ? implode(', ', $symptoms) : 'Tidak disebutkan').'.';

        $queue = DB::transaction(function () use ($patient, $data, $symptoms, $priority, $summary, $urgent) {
            $screening = Screening::create([
                'patient_id' => $patient->id,
                'main_complaint' => $data['main_complaint'],
                'duration' => $data['duration'],
                'other_symptoms' => $symptoms,
                'summary' => $summary,
                'priority' => $priority,
            ]);

            $last = Queue::whereDate('created_at', today())->lockForUpdate()->count();
            return Queue::create([
                'screening_id' => $screening->id,
                'number' => 'A-'.str_pad((string) ($last + 1), 3, '0', STR_PAD_LEFT),
                'status' => $urgent ? 'Prioritas medis' : 'Menunggu',
            ]);
        });

        return redirect()->route('queue.show', $queue);
    }

    public function queue(Queue $queue)
    {
        $queue->load('screening.patient');
        return view('queue.index', compact('queue'));
    }
}
