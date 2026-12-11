
<x-layouts.app title="Profile">

    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">
                Profile
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Ubah password akun Anda.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-5 rounded-xl">
                <i class="fas fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="card bg-base-100 shadow-md rounded-xl border">
            <div class="card-body">
                <h3 class="font-bold text-lg mb-4">
                    Ganti Password
                </h3>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2">
                            Password Lama
                        </label>

                        <input type="password"
                            name="current_password"
                            class="input input-bordered w-full @error('current_password') input-error @enderror"
                            placeholder="Masukkan password lama"
                            autocomplete="current-password">

                        @error('current_password')
                            <p class="text-red-500 text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2">
                            Password Baru
                        </label>

                        <input type="password"
                            name="password"
                            class="input input-bordered w-full @error('password') input-error @enderror"
                            placeholder="Masukkan password baru"
                            autocomplete="new-password">

                        @error('password')
                            <p class="text-red-500 text-xs mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold mb-2">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                            name="password_confirmation"
                            class="input input-bordered w-full"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password">
                    </div>

                    <button type="submit"
                        class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition">
                        <i class="fas fa-lock mr-1"></i>
                        Ganti Password
                    </button>
                </form>
            </div>
        </div>
    </div>

</x-layouts.app>
