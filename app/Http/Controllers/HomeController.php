<?php

namespace App\Http\Controllers;

use App\Models\Hewan;

class HomeController extends Controller
{
    public function index()
    {
        $hewans = Hewan::latest('id_hewan')->get();
        $jenisList = $hewans->pluck('jenis')->unique()->values();
        $stats = [
            'total' => $hewans->count(),
            'jenis' => $jenisList->count(),
            'pemilik' => $hewans->pluck('pemilik')->unique()->count(),
        ];

        return view('landing', compact('hewans', 'jenisList', 'stats'));
    }
}
