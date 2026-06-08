<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $totalGuru = Guru::count();
        $totalPria = Guru::where('jenis_kelamin', 'Pria')->count();
        $totalWanita = Guru::where('jenis_kelamin', 'Wanita')->count();

        return view('admin.dashboard', compact('totalGuru', 'totalPria', 'totalWanita'));
    }
}
