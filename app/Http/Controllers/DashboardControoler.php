<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total mahasiswa (user yang punya role mahasiswa)
        $totalMahasiswa = User::role('mahasiswa')->count();

        // Hitung total jadwal kuliah
        $totalJadwal = Jadwal::count();

        // Kirim data ke view
        return view('admin.dashboard', compact('totalMahasiswa', 'totalJadwal'));
    }
}
