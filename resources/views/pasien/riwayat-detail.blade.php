
<x-layouts.app title="Detail Pemeriksaan">
    <div class="container-fluid">
        <div class="mb-4">
            <a href="{{ route('pasien.riwayat') }}"
               class="btn btn-ghost btn-sm mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <h4 class="font-bold text-xl">Detail Pemeriksaan</h4>
            <p class="text-gray-500 text-sm">
                Informasi hasil pemeriksaan dan obat yang diberikan dokter.
            </p>
        </div>

        @php
            $dokter = $pendaftaran->jadwalPeriksa?->dokter;
            $periksaTerakhir = $pendaftaran->periksas->sortByDesc('id')->first();
            $totalBiaya = 0;
        @endphp

        <div class="card bg-base-100 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="font-bold text-lg mb-3">Informasi Pendaftaran</h5>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Nama Poli</p>
                        <p class="font-semibold">
                            {{ $dokter?->poli?->nama_poli ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Nama Dokter</p>
                        <p class="font-semibold">
                            {{ $dokter?->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Pendaftaran</p>
                        <p class="font-semibold">
                            {{ $pendaftaran->created_at?->format('d-m-Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Nomor Antrean</p>
                        <p class="font-semibold">
                            {{ $pendaftaran->no_antrian }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($pendaftaran->periksas as $periksa)
            @php
                $biayaPemeriksaan = $periksa->biaya_periksa ?? 0;
                $totalObat = $periksa->detailPeriksas->sum(
                    fn ($detail) => $detail->obat?->harga ?? 0
                );
                $totalBiaya = $totalBiaya + $biayaPemeriksaan + $totalObat;
            @endphp

            <div class="card bg-base-100 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="font-bold text-lg">Hasil Pemeriksaan</h5>

                    <div class="mb-4">
                        <p class="text-gray-500 text-sm">Tanggal Pemeriksaan</p>
                        <p class="font-semibold">
                            {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d-m-Y') }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <p class="text-gray-500 text-sm">Catatan Dokter</p>
                        <div class="bg-base-200 rounded-lg p-3">
                            {{ $periksa->catatan ?: 'Tidak ada catatan.' }}
                        </div>
                    </div>

                    <h6 class="font-bold mb-2">Daftar Obat</h6>

                    <div class="overflow-x-auto">
                        <table class="table table-bordered w-full">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Obat</th>
                                    <th>Kemasan</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($periksa->detailPeriksas as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $detail->obat?->nama_obat ?? '-' }}</td>
                                        <td>{{ $detail->obat?->kemasan ?? '-' }}</td>
                                        <td>
                                            Rp{{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            Tidak ada obat yang diberikan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between">
                            <span>Biaya Pemeriksaan</span>
                            <span>
                                Rp{{ number_format($biayaPemeriksaan, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Total Harga Obat</span>
                            <span>
                                Rp{{ number_format($totalObat, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="divider my-1"></div>

                        <div class="flex justify-between font-bold text-lg">
                            <span>Total Biaya</span>
                            <span>
                                Rp{{ number_format($biayaPemeriksaan + $totalObat, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.app>
