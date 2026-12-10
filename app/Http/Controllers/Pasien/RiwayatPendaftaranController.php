<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas'
        ])
        ->where('id_pasien', Auth::id())
        ->latest()
        ->get();

        return view('pasien.riwayat', compact('riwayat'));
    }

    public function detail($id)
    {
        $pendaftaran = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat'
        ])
        ->where('id_pasien', Auth::id())
        ->findOrFail($id);

        if ($pendaftaran->periksas->isEmpty()) {
            abort(404);
        }

        return view('pasien.riwayat-detail', compact('pendaftaran'));
    }
}
