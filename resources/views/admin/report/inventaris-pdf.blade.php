<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Barang</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #4472C4; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h1>Laporan Inventaris Barang</h1>
    <p class="subtitle">Sistem Informasi Inventaris Barang Kampus/Lab<br>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 12%;">Kode</th>
                <th style="width: 25%;">Nama Barang</th>
                <th style="width: 20%;">Spesifikasi</th>
                <th style="width: 10%;">Lokasi</th>
                <th style="width: 8%;">Kondisi</th>
                <th class="text-center" style="width: 6%;">Jumlah</th>
                <th class="text-right" style="width: 10%;">Harga Satuan</th>
                <th class="text-right" style="width: 12%;">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $index => $barang)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $barang->kode }}</td>
                    <td>{{ $barang->nama }}</td>
                    <td>{{ $barang->spesifikasi ?? '-' }}</td>
                    <td>{{ $barang->lokasi->nama ?? '-' }}</td>
                    <td>{{ $barang->kondisi->nama ?? '-' }}</td>
                    <td class="text-center">{{ $barang->jumlah }}</td>
                    <td class="text-right">{{ $barang->harga_satuan ? 'Rp ' . number_format($barang->harga_satuan, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $barang->harga_satuan ? 'Rp ' . number_format($barang->jumlah * $barang->harga_satuan, 0, ',', '.') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        @if($barangs->isNotEmpty())
            <tfoot>
                <tr style="background-color: #e8eaf6; font-weight: bold;">
                    <td colspan="6" class="text-right">TOTAL</td>
                    <td class="text-center">{{ $barangs->sum('jumlah') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($barangs->sum(function($b) { return $b->jumlah * ($b->harga_satuan ?? 0); }), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Informasi Inventaris</p>
    </div>
</body>
</html>