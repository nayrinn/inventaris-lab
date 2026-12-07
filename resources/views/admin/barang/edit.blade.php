<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Barang: {{ $barang->nama }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow overflow-hidden sm:rounded-md p-6">
                <form action="{{ route('admin.barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="kode" class="block text-sm font-medium text-gray-700">Kode Barang <span class="text-red-500">*</span></label>
                            <input type="text" name="kode" id="kode" value="{{ old('kode', $barang->kode) }}" required maxlength="50"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('kode')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Barang <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $barang->nama) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('nama')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="spesifikasi" class="block text-sm font-medium text-gray-700">Spesifikasi</label>
                        <textarea name="spesifikasi" id="spesifikasi" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="lokasi_id" class="block text-sm font-medium text-gray-700">Lokasi <span class="text-red-500">*</span></label>
                            <select name="lokasi_id" id="lokasi_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih Lokasi</option>
                                @foreach($lokasis as $lokasi)
                                    <option value="{{ $lokasi->id }}" {{ old('lokasi_id', $barang->lokasi_id) == $lokasi->id ? 'selected' : '' }}>{{ $lokasi->nama }}</option>
                                @endforeach
                            </select>
                            @error('lokasi_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="kondisi_id" class="block text-sm font-medium text-gray-700">Kondisi <span class="text-red-500">*</span></label>
                            <select name="kondisi_id" id="kondisi_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih Kondisi</option>
                                @foreach($kondisis as $kondisi)
                                    <option value="{{ $kondisi->id }}" {{ old('kondisi_id', $barang->kondisi_id) == $kondisi->id ? 'selected' : '' }}>{{ $kondisi->nama }}</option>
                                @endforeach
                            </select>
                            @error('kondisi_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah <span class="text-red-500">*</span></label>
                            <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $barang->jumlah) }}" required min="0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('jumlah')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="harga_satuan" class="block text-sm font-medium text-gray-700">Harga Satuan</label>
                            <input type="number" name="harga_satuan" id="harga_satuan" value="{{ old('harga_satuan', $barang->harga_satuan) }}" step="0.01" min="0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('harga_satuan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="tanggal_perolehan" class="block text-sm font-medium text-gray-700">Tanggal Perolehan</label>
                            <input type="date" name="tanggal_perolehan" id="tanggal_perolehan" value="{{ old('tanggal_perolehan', $barang->tanggal_perolehan?->format('Y-m-d')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('tanggal_perolehan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="sumber_dana" class="block text-sm font-medium text-gray-700">Sumber Dana</label>
                            <input type="text" name="sumber_dana" id="sumber_dana" value="{{ old('sumber_dana', $barang->sumber_dana) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="block text-sm font-medium text-gray-700">Foto {{ $barang->foto ? '(kosongkan untuk tidak mengubah)' : '' }}</label>
                        @if($barang->foto)
                            <div class="mt-1 mb-2">
                                <img src="{{ asset('storage/' . $barang->foto) }}" alt="Foto Barang" class="h-24 w-auto rounded border">
                            </div>
                        @endif
                        <input type="file" name="foto" id="foto" accept="image/*"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('foto')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="catatan" class="block text-sm font-medium text-gray-700">Catatan</label>
                        <textarea name="catatan" id="catatan" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('catatan', $barang->catatan) }}</textarea>
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">Update</button>
                        <a href="{{ route('admin.barang.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>