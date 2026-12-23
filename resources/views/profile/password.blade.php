<x-layouts.app title="Profile">

    @php
        $user = Auth::user();
    @endphp

    <div class="max-w-5xl mx-auto">
        {{-- Header --}}
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-slate-800">Profile Akun</h2>
            <p class="text-sm text-slate-500 mt-1">Lihat data akun dan ubah password Anda.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            {{-- Profile Card --}}
            <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
                <div class="card-body p-8">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xl font-bold">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">{{ $user->nama }}</h3>
                            <p class="text-sm text-slate-500 capitalize">{{ $user->role }}</p>
                        </div>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-slate-500">Email</span>
                            <span class="font-medium text-slate-800 text-right">{{ $user->email }}</span>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-slate-500">No. KTP</span>
                            <span class="font-medium text-slate-800 text-right">{{ $user->no_ktp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-slate-500">No. HP</span>
                            <span class="font-medium text-slate-800 text-right">{{ $user->no_hp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-slate-500">Alamat</span>
                            <span class="font-medium text-slate-800 text-right">{{ $user->alamat ?? '-' }}</span>
                        </div>

                        @if ($user->role === 'pasien')
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-slate-500">No. Rekam Medis</span>
                            <span class="font-medium text-slate-800 text-right">{{ $user->no_rm ?? '-' }}</span>
                        </div>
                        @endif

                        @if ($user->role === 'dokter')
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Poli</span>
                            <span class="font-medium text-slate-800 text-right">{{ $user->poli->nama_poli ?? '-' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Password Card --}}
            <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
                <div class="card-body p-8">
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-slate-800">Ganti Password</h3>
                        <p class="text-sm text-slate-500 mt-1">Gunakan password yang kuat dan mudah Anda ingat.</p>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Password Lama --}}
                        <div class="mb-5">
                            <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                                Password Lama <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="current_password" id="current_password" autocomplete="current-password"
                                class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                      @error('current_password') border-red-500 @enderror"
                                required>
                            @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-5">
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                                Password Baru <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password" id="password" autocomplete="new-password"
                                class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                      @error('password') border-red-500 @enderror"
                                required>
                            @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="mb-8">
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                                Konfirmasi Password Baru <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                                class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                      @error('password_confirmation') border-red-500 @enderror" required>
                            @error('password_confirmation')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                                <i class="fas fa-key mr-1"></i>
                                Simpan Password
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</x-layouts.app>
