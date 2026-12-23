<x-layouts.app title="Periksa Pasien">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Periksa Pasien</h2>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">Keluhan</th>
                            <th class="px-6 py-4">Waktu Daftar</th>
                            <th class="px-6 py-4">No Antrian</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPasien as $dp)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $dp->pasien->nama }}</td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $dp->jadwalPeriksa?->hari ?? '-' }}
                                <span class="text-xs block">{{ $dp->jadwalPeriksa?->jam_mulai }} - {{ $dp->jadwalPeriksa?->jam_selesai }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $dp->keluhan ?: '-' }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $dp->created_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $dp->no_antrian }}</td>
                            <td class="px-6 py-4 text-right">
                                @if ($dp->periksas->isNotEmpty())
                                <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                    <i class="fas fa-circle-check mr-1"></i>Sudah Diperiksa
                                </span>
                                @else
                                <a href="{{ route('periksa-pasien.create', $dp->id) }}"
                                    class="btn btn-sm bg-amber-500 hover:bg-amber-600 text-white border-none rounded-lg px-4">
                                    <i class="fas fa-stethoscope"></i>
                                    Periksa
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Tidak ada data pasien periksa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
