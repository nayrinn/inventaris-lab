<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Barang: {{ $barang->nama }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.barang.edit', $barang) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 transition">Edit</a>
                <a href="{{ route('admin.barang.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow overflow-hidden sm:rounded-md p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($barang->foto)
                        <div class="md:col-span-1">
                            <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama }}" class="w-full h-auto rounded-lg border">
                        </div>
                    @endif

                    <div>
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Kode</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->kode }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama Barang</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->nama }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Spesifikasi</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->spesifikasi ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Lokasi</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->lokasi->nama ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Kondisi</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $barang->kondisi->kode === 'Baik' ? 'bg-green-100 text-green-800' : ($barang->kondisi->kode === 'Rusak Ringan' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $barang->kondisi->nama ?? '-' }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Jumlah Total</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->jumlah }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tersedia</dt>
                                <dd class="mt-1 text-sm font-medium {{ $barang->tersedia < 1 ? 'text-red-600' : 'text-green-600' }}">{{ $barang->tersedia }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Harga Satuan</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->harga_satuan ? 'Rp ' . number_format($barang->harga_satuan, 0, ',', '.') : '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Nilai</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->harga_satuan ? 'Rp ' . number_format($barang->jumlah * $barang->harga_satuan, 0, ',', '.') : '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Tanggal Perolehan</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->tanggal_perolehan?->format('d/m/Y') ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Sumber Dana</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->sumber_dana ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Catatan</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $barang->catatan ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <h3 class="px-6 py-4 border-b border-gray-200 text-lg font-medium text-gray-900">Riwayat Peminjaman</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Kembali Rencana</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Kembali Aktual</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disetujui</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($barang->peminjaman as $p)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $p->kode }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $p->user->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $p->jumlah }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $p->tanggal_pinjam?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $p->tanggal_kembali_rencana?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $p->tanggal_kembali_aktual?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full {{ match($p->status) { 'dipinjam' => 'bg-blue-100 text-blue-800', 'dikembalikan' => 'bg-green-100 text-green-800', 'terlambat' => 'bg-red-100 text-red-800', 'dibatalkan' => 'bg-gray-100 text-gray-800' } }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $p->approvedBy->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada riwayat peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-md mt-6">
                <h3 class="px-6 py-4 border-b border-gray-200 text-lg font-medium text-gray-900">Riwayat Mutasi</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kondisi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($barang->mutasi->sortByDesc('tanggal') as $m)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900"><a href="{{ route('admin.mutasi.show', $m) }}" class="text-blue-600 hover:text-blue-900">{{ $m->kode }}</a></td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $m->tanggal?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $m->lokasiAsal->nama }} → {{ $m->lokasiTujuan->nama }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $m->kondisiLama->nama }} → {{ $m->kondisiBaru->nama }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $m->user->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada riwayat mutasi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>