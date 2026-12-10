
<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="font-bold text-xl">Riwayat Pendaftaran Poli</h4>
            <p class="text-gray-500 text-sm">
                Daftar riwayat pendaftaran pemeriksaan poli Anda.
            </p>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Poli</th>
                                <th>Dokter</th>
                                <th>Jadwal Praktik</th>
                                <th>Tanggal Pendaftaran</th>
                                <th>No. Antrean</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayat as $item)
                                @php
                                    $jadwal = $item->jadwalPeriksa;
                                    $dokter = $jadwal?->dokter;
                                    $sudahDiperiksa = $item->periksas->isNotEmpty();
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $dokter?->poli?->nama_poli ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $dokter?->nama ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($jadwal)
                                            {{ $jadwal->hari }}
                                            <br>
                                            <span class="text-sm text-gray-500">
                                                {{ $jadwal->jam_mulai }}
                                                - {{ $jadwal->jam_selesai }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->created_at?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->no_antrian }}
                                    </td>

                                    <td>
                                        @if ($sudahDiperiksa)
                                            <span class="badge badge-success">
                                                Sudah Diperiksa
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                Menunggu Pemeriksaan
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sudahDiperiksa)
                                            <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
                                               class="btn btn-sm btn-primary">
                                                Detail
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-6">
                                        Belum ada riwayat pendaftaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
