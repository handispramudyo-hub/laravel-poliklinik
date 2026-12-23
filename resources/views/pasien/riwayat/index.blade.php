<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
        <a href="{{ route('pasien.daftar') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl text-sm font-semibold transition">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli
        </a>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Tanggal Daftar</th>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Jadwal Periksa</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftarans as $daftar)
                        @php
                            $jadwal = $daftar->jadwalPeriksa;
                            $dokter = $jadwal?->dokter;
                            $sudahDiperiksa = $daftar->periksas->isNotEmpty();
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $daftar->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $dokter?->poli?->nama_poli ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                Dr. {{ $dokter?->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $jadwal?->hari ?? '-' }}
                                <br>
                                <span class="text-xs">{{ $jadwal?->jam_mulai }} - {{ $jadwal?->jam_selesai }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $daftar->no_antrian }}</td>
                            <td class="px-6 py-4">
                                @if ($sudahDiperiksa)
                                <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                    <i class="fas fa-circle-check mr-1"></i>Sudah Diperiksa
                                </span>
                                @else
                                <span class="badge bg-amber-100 text-amber-700 border border-amber-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                    <i class="fas fa-clock mr-1"></i>Belum Diperiksa
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($sudahDiperiksa)
                                <a href="{{ route('pasien.riwayat.show', $daftar->id) }}"
                                    class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                                @else
                                <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada pendaftaran poli
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
