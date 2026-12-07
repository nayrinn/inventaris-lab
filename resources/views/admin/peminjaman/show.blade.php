<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Peminjaman: {{ $peminjaman->kode }}</h2>
            <a href="{{ route('admin.peminjaman.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow overflow-hidden sm:rounded-md p-6 mb-6">
                <dl class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kode</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->kode }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full {{ match($peminjaman->status) { 'dipinjam' => 'bg-blue-100 text-blue-800', 'dikembalikan' => 'bg-green-100 text-green-800', 'terlambat' => 'bg-red-100 text-red-800', 'dibatalkan' => 'bg-gray-100 text-gray-800' } }}">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Peminjam</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->user->name }} ({{ $peminjaman->user->email }})</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Barang</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->barang->nama }} ({{ $peminjaman->barang->kode }})</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Lokasi Barang</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->barang->lokasi->nama ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Kondisi Barang</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->barang->kondisi->nama ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Jumlah</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->jumlah }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Pinjam</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->tanggal_pinjam?->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Kembali Rencana</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->tanggal_kembali_rencana?->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Kembali Aktual</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->tanggal_kembali_aktual?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Disetujui Oleh</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->approvedBy->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Disetujui</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->approved_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Keperluan</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->keperluan }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Catatan</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $peminjaman->catatan ?? '-' }}</dd>
                        </div>
                    </div>
                </dl>

                @if($peminjaman->status === 'dipinjam')
                    <div class="mt-6 flex space-x-2">
                        <form action="{{ route('admin.peminjaman.kembali', $peminjaman) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="tanggal_kembali_aktual" value="{{ now()->format('Y-m-d') }}">
                            <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition" onclick="return confirm('Tandai sebagai dikembalikan hari ini?')">Tandai Dikembalikan</button>
                        </form>
                        <form action="{{ route('admin.peminjaman.batal', $peminjaman) }}" method="POST" class="flex-1" onsubmit="return confirm('Batalkan peminjaman ini?')">
                            @csrf @method('POST')
                            <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">Batalkan</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>