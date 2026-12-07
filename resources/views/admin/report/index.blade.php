<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Inventaris</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Total Barang</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalBarang }}</div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Total Item</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalItem }}</div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Total Nilai</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Sedang Dipinjam</div>
                    <div class="mt-2 text-3xl font-bold text-blue-600">{{ $dipinjam }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Barang per Lokasi</h3>
                    @if($byLokasi->isEmpty())
                        <p class="text-gray-500">Belum ada data</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($byLokasi as $lokasi => $jumlah)
                                <li class="flex justify-between">
                                    <span>{{ $lokasi ?? 'Tanpa Lokasi' }}</span>
                                    <span class="font-medium">{{ $jumlah }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Barang per Kondisi</h3>
                    @if($byKondisi->isEmpty())
                        <p class="text-gray-500">Belum ada data</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($byKondisi as $kondisi => $jumlah)
                                <li class="flex justify-between">
                                    <span>{{ $kondisi ?? 'Tanpa Kondisi' }}</span>
                                    <span class="font-medium">{{ $jumlah }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Export Laporan</h3>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('admin.report.inventaris.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                        Export Inventaris PDF
                    </a>
                    <a href="{{ route('admin.report.inventaris.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                        Export Inventaris Excel
                    </a>
                    <a href="{{ route('admin.report.peminjaman.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                        Export Peminjaman PDF
                    </a>
                    <a href="{{ route('admin.report.peminjaman.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                        Export Peminjaman Excel
                    </a>
                    <a href="{{ route('admin.report.mutasi.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                        Export Mutasi PDF
                    </a>
                    <a href="{{ route('admin.report.mutasi.excel') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                        Export Mutasi Excel
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>