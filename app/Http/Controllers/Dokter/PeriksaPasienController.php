<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeriksaPasienController extends Controller
{
    
public function index()
{
    $riwayat = DaftarPoli::with([
        'pasien',
        'jadwalPeriksa.dokter.poli',
        'periksas'
    ])
    ->whereHas('jadwalPeriksa', function ($query) {
        $query->where('id_dokter', Auth::id());
    })
    ->latest()
    ->get();

   return view('dokter.periksa-pasien.index', [
    'daftarPasien' => $riwayat
]);
}


    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer',
        ]);

        $obatIds = json_decode($request->obat_json, true);

        $periksa = Periksa::create([
    'id_daftar_poli' => $request->id_daftar_poli,
    'tgl_periksa' => now(),
    'catatan' => $request->catatan,
    'biaya_periksa' => 150000,
]);

        if (is_array($obatIds)) {
            foreach ($obatIds as $idObat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $idObat,
                ]);
            }
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}