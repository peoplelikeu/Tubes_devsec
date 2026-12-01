<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        switch ($role) {
            case 'admin':
                return view('dashboard.admin');

            case 'nurse':
                return view('dashboard.nurse');

            case 'general_doctor':
                return view('dashboard.general-doctor');

            case 'specialist_doctor':
                return view('dashboard.specialist-doctor');

            case 'patient':
                return view('dashboard.patient');

            default:
                abort(403, 'Role tidak dikenali.');
        }
    }
}
