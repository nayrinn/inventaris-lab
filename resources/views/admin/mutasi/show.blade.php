<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Mutasi: {{ $mutasi->kode }}</h2>
            <a href="{{ route('admin.mutasi.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow overflow-hidden sm:rounded-md p-6">
                <dl class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kode</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->kode }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Mutasi</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->tanggal?->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Barang</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <a href="{{ route('admin.barang.show', $mutasi->barang) }}" class="text-blue-600 hover:text-blue-900">{{ $mutasi->barang->nama }} ({{ $mutasi->barang->kode }})</a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Petugas</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Lokasi Asal</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->lokasiAsal->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Lokasi Tujuan</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->lokasiTujuan->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kondisi Lama</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->kondisiLama->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kondisi Baru</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->kondisiBaru->nama }}</dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Keterangan</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $mutasi->keterangan ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
