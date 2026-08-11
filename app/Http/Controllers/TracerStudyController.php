<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

class TracerStudyController extends Controller
{
    public function index(Request $request)
    {
        $alumni = Alumni::query()
            ->when($request->nama, function ($query, $nama) {
                $query->where('nama', 'like', '%' . $nama . '%');
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        $total = Alumni::count();

        $bekerja = Alumni::where('status', 'Bekerja')->count();

        $wirausaha = Alumni::where('status', 'Wirausaha')->count();

        $studi = Alumni::where('status', 'Melanjutkan Studi')->count();

        $belumBekerja = Alumni::where('status', 'Belum Bekerja')->count();

        return view('tracer.index', compact(
            'alumni',
            'total',
            'bekerja',
            'wirausaha',
            'studi',
            'belumBekerja'
        ));
    }

    public function export(Request $request)
    {
        $alumni = Alumni::query()
            ->when($request->nama, function ($query, $nama) {
                $query->where('nama', 'like', '%' . $nama . '%');
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        $filename = 'data-tracer-study-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($alumni) {
            $handle = fopen('php://output', 'w');

            // Header CSV
            fputcsv($handle, [
                'No',
                'Nama',
                'Angkatan',
                'Email',
                'Fakultas',
                'Status',
                'Perusahaan / Institusi',
                'Jabatan',
                'Bidang Pekerjaan',
            ]);

            foreach ($alumni as $index => $row) {
                fputcsv($handle, [
                    $index + 1,
                    $row->nama,
                    $row->angkatan,
                    $row->email,
                    $row->fakultas?->nama ?? '-',
                    $row->status,
                    $row->perusahaan ?? '-',
                    $row->jabatan ?? '-',
                    $row->bidang_pekerjaan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename);
    }
}