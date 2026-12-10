
<x-layouts.app title="Daftar Poli">

    <div class="flex items-center justify-center px-4">
        <div class="w-full max-w-3xl">
            <div class="card bg-base-100 shadow">
                <div class="card-body">

                    <h2 class="text-2xl font-bold text-center mb-6">
                        🏥 Pendaftaran Poli
                    </h2>

                    {{-- Toast Success --}}
                    @if (session('message'))
                    <div id="toastSuccess" class="toast toast-top toast-end z-50">
                        <div class="alert alert-success shadow-lg">
                            <span>{{ session('message') }}</span>
                        </div>
                    </div>
                    @endif

                    {{-- Error --}}
                    @if ($errors->any())
                    <div class="alert alert-error mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('pasien.daftar.submit') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id_pasien" value="{{ $user->id }}">

                        {{-- Nomor RM --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Nomor Rekam Medis
                            </label>

                            <input
                                type="text"
                                name="no_rm"
                                value="{{ old('no_rm', $user->no_rm) }}"
                                class="w-full border-2 rounded-lg p-2"
                                placeholder="Masukkan nomor rekam medis"
                            >
                        </div>

                        {{-- Pilih Poli --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Pilih Poli
                            </label>

                            <select
                                name="id_poli"
                                id="poliSelect"
                                class="w-full border-2 rounded-lg p-2"
                                required
                            >
                                <option value="">-- Pilih Poli --</option>

                                @foreach ($polis as $poli)
                                    <option
                                        value="{{ $poli->id }}"
                                        {{ old('id_poli') == $poli->id ? 'selected' : '' }}
                                    >
                                        {{ $poli->nama_poli }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pilih Jadwal --}}
                        <div class="mb-4">
                            <label class="font-semibold block mb-1">
                                Pilih Jadwal Periksa
                            </label>

                            <select
                                name="id_jadwal"
                                id="jadwalSelect"
                                class="w-full border-2 rounded-lg p-2"
                                required
                                disabled
                            >
                                <option value="">-- Pilih Poli Terlebih Dahulu --</option>

                                @foreach ($jadwals as $jadwal)
                                    <option
                                        value="{{ $jadwal->id }}"
                                        data-poli="{{ $jadwal->dokter->id_poli ?? '' }}"
                                    >
                                        {{ $jadwal->hari }}
                                        {{ $jadwal->jam_mulai }} -
                                        {{ $jadwal->jam_selesai }}
                                        Dr. {{ $jadwal->dokter->nama ?? '--' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Keluhan --}}
                        <div class="mb-6">
                            <label class="font-semibold block mb-1">
                                Keluhan
                            </label>

                            <textarea
                                name="keluhan"
                                rows="3"
                                class="w-full border-2 rounded-lg p-2"
                                placeholder="Tulis keluhan anda..."
                            >{{ old('keluhan') }}</textarea>
                        </div>

                        {{-- Tombol Daftar --}}
                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition"
                            >
                                Daftar Poli
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const poliSelect = document.getElementById("poliSelect");
            const jadwalSelect = document.getElementById("jadwalSelect");

            // Simpan seluruh jadwal dokter
            const semuaJadwal = Array.from(jadwalSelect.options)
                .filter(option => option.value !== "")
                .map(option => option.cloneNode(true));

            // Jadwal lama jika validasi sebelumnya gagal
            const jadwalLama = @json(old('id_jadwal'));

            function filterJadwal() {

                const poliId = poliSelect.value;

                // Kosongkan pilihan jadwal
                jadwalSelect.innerHTML = "";

                const pilihanAwal = document.createElement("option");
                pilihanAwal.value = "";
                pilihanAwal.textContent = poliId
                    ? "-- Pilih Jadwal --"
                    : "-- Pilih Poli Terlebih Dahulu --";

                jadwalSelect.appendChild(pilihanAwal);

                // Filter jadwal berdasarkan poli
                const jadwalSesuai = semuaJadwal.filter(function (option) {
                    return option.dataset.poli === poliId && poliId !== "";
                });

                // Masukkan jadwal yang sesuai
                jadwalSesuai.forEach(function (option) {
                    jadwalSelect.appendChild(option.cloneNode(true));
                });

                // Aktifkan jadwal jika poli sudah dipilih
                jadwalSelect.disabled = poliId === "";

                // Jika tidak ada jadwal
                if (poliId !== "" && jadwalSesuai.length === 0) {
                    pilihanAwal.textContent = "-- Jadwal Belum Tersedia --";
                }

                // Pulihkan jadwal sebelumnya jika masih sesuai
                if (
                    jadwalLama &&
                    jadwalSesuai.some(option => option.value === String(jadwalLama))
                ) {
                    jadwalSelect.value = jadwalLama;
                }
            }

            // Jalankan saat poli berubah
            poliSelect.addEventListener("change", function () {
                filterJadwal();
            });

            // Jalankan saat halaman pertama kali dibuka
            filterJadwal();

        });
    </script>
    @endpush

</x-layouts.app>
