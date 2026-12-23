<x-layouts.app title="Dokter Dashboard">

    @php
        $dokter = auth()->user();
        $dokterId = $dokter->id;
        $jadwalCount = \App\Models\JadwalPeriksa::where('id_dokter', $dokterId)->count();
        $periksaCount = \App\Models\Periksa::whereHas('daftarPoli.jadwalPeriksa', fn ($q) => $q->where('id_dokter', $dokterId))->count();
        $daftarCount = \App\Models\DaftarPoli::whereHas('jadwalPeriksa', fn ($q) => $q->where('id_dokter', $dokterId))->count();
    @endphp

    <div class="space-y-6">

        <div class="rounded-2xl bg-base-100 shadow-sm border border-base-300 p-6">
            <h1 class="text-2xl font-bold">Halo, Selamat Datang Dokter</h1>
            <p class="text-base-content/60 text-sm mt-1">
                Anda masuk sebagai <span class="font-semibold">{{ $dokter->nama }}</span>
                <span class="badge badge-secondary badge-sm uppercase ml-1">dokter</span>
            </p>
            <p class="text-sm text-base-content/60 mt-2">
                Poli: <span class="font-semibold">{{ $dokter->poli->nama_poli ?? '-' }}</span>
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-base-100 border border-base-300 p-5">
                <p class="text-xs uppercase tracking-widest text-base-content/50">Jadwal Periksa Saya</p>
                <p class="text-3xl font-bold mt-1">{{ $jadwalCount }}</p>
            </div>
            <div class="rounded-2xl bg-base-100 border border-base-300 p-5">
                <p class="text-xs uppercase tracking-widest text-base-content/50">Pasien Diperiksa</p>
                <p class="text-3xl font-bold mt-1">{{ $periksaCount }}</p>
            </div>
            <div class="rounded-2xl bg-base-100 border border-base-300 p-5">
                <p class="text-xs uppercase tracking-widest text-base-content/50">Pendaftaran Pasien</p>
                <p class="text-3xl font-bold mt-1">{{ $daftarCount }}</p>
            </div>
        </div>

    </div>

</x-layouts.app>
