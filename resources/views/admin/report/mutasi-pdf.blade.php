<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Barang</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 4px; text-align: left; }
        th { background-color: #4472C4; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h1>Laporan Mutasi Barang</h1>
    <p class="subtitle">Sistem Informasi Inventaris Barang Kampus/Lab<br>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 13%;">Kode</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 20%;">Barang</th>
                <th style="width: 14%;">Lokasi Asal</th>
                <th style="width: 14%;">Lokasi Tujuan</th>
                <th style="width: 9%;">Kondisi Lama</th>
                <th style="width: 9%;">Kondisi Baru</th>
                <th style="width: 8%;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mutasi as $i => $m)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $m->kode }}</td>
                    <td>{{ $m->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $m->barang->nama }} ({{ $m->barang->kode }})</td>
                    <td>{{ $m->lokasiAsal->nama }}</td>
                    <td>{{ $m->lokasiTujuan->nama }}</td>
                    <td>{{ $m->kondisiLama->nama }}</td>
                    <td>{{ $m->kondisiBaru->nama }}</td>
                    <td>{{ $m->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center">Belum ada data mutasi</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
