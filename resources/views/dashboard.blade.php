<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Hero --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700 p-6 sm:p-8 text-white shadow-lg">
                <div class="absolute -top-20 -right-16 h-64 w-64 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-28 right-32 h-72 w-72 rounded-full bg-white/5"></div>

                <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                        <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight">Selamat datang, {{ auth()->user()->name }}</h1>
                        <p class="mt-2 max-w-xl text-sm text-blue-100">
                            @if(auth()->user()->isAdmin())
                                Ringkasan inventaris laboratorium dan aktivitas peminjaman hari ini.
                            @else
                                Ringkasan aktivitas peminjaman dan ketersediaan barang laboratorium.
                            @endif
                        </p>
                        <span class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-blue-50 ring-1 ring-inset ring-white/25">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Laboran' }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.barang.create') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50">
                                + Tambah Barang
                            </a>
                            <a href="{{ route('admin.peminjaman.create') }}" class="inline-flex items-center rounded-lg bg-white/15 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/40 transition hover:bg-white/20">
                                Peminjaman Baru
                            </a>
                            <a href="{{ route('admin.report.index') }}" class="inline-flex items-center rounded-lg bg-white/15 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/40 transition hover:bg-white/20">
                                Laporan
                            </a>
                        @else
                            <a href="{{ route('laboran.barang.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50">
                                Lihat Barang
                            </a>
                            <a href="{{ route('laboran.peminjaman.create') }}" class="inline-flex items-center rounded-lg bg-white/15 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/40 transition hover:bg-white/20">
                                Ajukan Peminjaman
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Stat cards --}}
            @php
                $cards = auth()->user()->isAdmin() ? [
                    ['label' => 'Jenis Barang', 'value' => $stats['barang'], 'sub' => $stats['unit'].' unit terdaftar', 'tone' => 'bg-blue-50 text-blue-600', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    ['label' => 'Tersedia', 'value' => $stats['tersedia'], 'sub' => 'unit siap dipinjam', 'tone' => 'bg-emerald-50 text-emerald-600', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0'],
                    ['label' => 'Sedang Dipinjam', 'value' => $stats['dipinjam'], 'sub' => $stats['pending'].' menunggu persetujuan', 'tone' => 'bg-amber-50 text-amber-600', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                    ['label' => 'Terlambat', 'value' => $stats['terlambat'], 'sub' => 'peminjaman lewat tenggat', 'tone' => 'bg-red-50 text-red-600', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0'],
                ] : [
                    ['label' => 'Peminjaman Aktif', 'value' => $stats['aktif'], 'sub' => 'sedang berjalan', 'tone' => 'bg-blue-50 text-blue-600', 'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
                    ['label' => 'Menunggu Persetujuan', 'value' => $stats['pending'], 'sub' => 'belum disetujui admin', 'tone' => 'bg-amber-50 text-amber-600', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0'],
                    ['label' => 'Terlambat', 'value' => $stats['terlambat'], 'sub' => 'segera kembalikan', 'tone' => 'bg-red-50 text-red-600', 'icon' => 'M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z'],
                    ['label' => 'Selesai', 'value' => $stats['selesai'], 'sub' => 'sudah dikembalikan', 'tone' => 'bg-emerald-50 text-emerald-600', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                @foreach($cards as $card)
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
                                <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900">{{ number_format($card['value'], 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $card['sub'] }}</p>
                            </div>
                            <span class="shrink-0 rounded-lg p-2.5 {{ $card['tone'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                                </svg>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if(auth()->user()->isAdmin() && $stats['pending'] > 0)
                <a href="{{ route('admin.peminjaman.index') }}" class="flex items-center justify-between gap-4 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 transition hover:bg-amber-100">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-amber-100 p-2 text-amber-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0" />
                            </svg>
                        </span>
                        <p class="text-sm font-medium text-amber-800">{{ $stats['pending'] }} pengajuan peminjaman menunggu persetujuan.</p>
                    </div>
                    <span class="shrink-0 text-sm font-semibold text-amber-700">Tinjau &rarr;</span>
                </a>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                {{-- Recent loans --}}
                <div class="xl:col-span-2 min-w-0 rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">Peminjaman Terbaru</h3>
                            <p class="text-xs text-gray-500">{{ auth()->user()->isAdmin() ? 'Aktivitas seluruh laboran' : 'Aktivitas peminjaman kamu' }}</p>
                        </div>
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.peminjaman.index') : route('laboran.peminjaman.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                            Lihat semua &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50/70">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 whitespace-nowrap">Kode</th>
                                    @if(auth()->user()->isAdmin())
                                        <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 whitespace-nowrap">Peminjam</th>
                                    @endif
                                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 whitespace-nowrap">Barang</th>
                                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 whitespace-nowrap">Tgl Kembali</th>
                                    <th class="px-5 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 whitespace-nowrap">Status</th>
                                    <th class="px-5 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($peminjaman as $p)
                                    <tr class="transition hover:bg-gray-50/60">
                                        <td class="whitespace-nowrap px-5 py-3 text-sm font-medium text-gray-900">{{ $p->kode }}</td>
                                        @if(auth()->user()->isAdmin())
                                            <td class="whitespace-nowrap px-5 py-3 text-sm text-gray-700">{{ $p->user->name ?? '-' }}</td>
                                        @endif
                                        <td class="px-5 py-3 text-sm text-gray-700">{{ $p->barang->nama ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-5 py-3 text-sm {{ $p->isTerlambat() ? 'font-medium text-red-600' : 'text-gray-500' }}">
                                            {{ $p->tanggal_kembali_rencana?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3 text-sm">
                                            @if($p->status === 'dipinjam' && ! $p->approved_at)
                                                <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">Menunggu</span>
                                            @elseif($p->isTerlambat())
                                                <span class="inline-flex rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">Terlambat</span>
                                            @else
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ match($p->status) {
                                                    'dipinjam' => 'bg-blue-100 text-blue-800',
                                                    'dikembalikan' => 'bg-emerald-100 text-emerald-800',
                                                    default => 'bg-gray-100 text-gray-600',
                                                } }}">
                                                    {{ ucfirst($p->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3 text-right text-sm">
                                            <a href="{{ auth()->user()->isAdmin() ? route('admin.peminjaman.show', $p) : route('laboran.peminjaman.show', $p) }}" class="font-medium text-blue-600 hover:text-blue-700">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="px-5 py-10 text-center text-sm text-gray-500">
                                            Belum ada data peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Condition breakdown --}}
                <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">Kondisi Barang</h3>
                        <p class="text-xs text-gray-500">Distribusi unit per kondisi</p>
                    </div>

                    <div class="space-y-4 p-5">
                        @php $totalUnit = max($kondisi->sum('barangs_sum_jumlah'), 1); @endphp

                        @forelse($kondisi as $k)
                            @php
                                $jumlah = (int) $k->barangs_sum_jumlah;
                                $persen = round($jumlah / $totalUnit * 100);
                                $barColor = match($k->kode) {
                                    'Baik' => 'bg-emerald-500',
                                    'Rusak Ringan' => 'bg-amber-500',
                                    'Rusak Berat' => 'bg-red-500',
                                    default => 'bg-gray-400',
                                };
                            @endphp
                            <div>
                                <div class="mb-1.5 flex items-center justify-between text-sm">
                                    <span class="font-medium text-gray-700">{{ $k->nama }}</span>
                                    <span class="text-gray-500">{{ $jumlah }} unit &middot; {{ $persen }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $persen }}%; {{ $jumlah > 0 ? 'min-width: 6px' : '' }}"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada data kondisi.</p>
                        @endforelse

                        <a href="{{ auth()->user()->isAdmin() ? route('admin.report.index') : route('laboran.barang.index') }}" class="inline-flex text-sm font-medium text-blue-600 hover:text-blue-700">
                            {{ auth()->user()->isAdmin() ? 'Lihat laporan' : 'Lihat barang' }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
