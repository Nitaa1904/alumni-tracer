<?php

namespace App\Http\Controllers;

use App\Models\Alumni;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlumni = Alumni::count();

        $bekerja = Alumni::where('status', 'Bekerja')->count();

        $wirausaha = Alumni::where('status', 'Wirausaha')->count();

        $melanjutkanStudi = Alumni::where('status', 'Melanjutkan Studi')->count();

        $belumBekerja = Alumni::where('status', 'Belum Bekerja')->count();

        $persentaseBekerja = $totalAlumni > 0
            ? round(($bekerja / $totalAlumni) * 100)
            : 0;

        $persentaseWirausaha = $totalAlumni > 0
            ? round(($wirausaha / $totalAlumni) * 100)
            : 0;

        $persentaseStudi = $totalAlumni > 0
            ? round(($melanjutkanStudi / $totalAlumni) * 100)
            : 0;

        $persentaseBelumBekerja = $totalAlumni > 0
            ? round(($belumBekerja / $totalAlumni) * 100)
            : 0;

        return view('dashboard', compact(
            'totalAlumni',
            'bekerja',
            'wirausaha',
            'melanjutkanStudi',
            'belumBekerja',
            'persentaseBekerja',
            'persentaseWirausaha',
            'persentaseStudi',
            'persentaseBelumBekerja'
        ));
    }
}