<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Barang</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 4px; text-align: left; }
        th { background-color: #4472C4; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; text-align: right; font-size: 9px; color: #666; }
        .status { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 9px; }
        .status-dipinjam { background: #dbeafe; color: #1e40af; }
        .status-dikembalikan { background: #dcfce7; color: #166534; }
        .status-terlambat { background: #fee2e2; color: #991b1b; }
        .status-dibatalkan { background: #f3f4f6; color: #374151; }
    </style>
</head>
<body>
    <h1>Laporan Peminjaman Barang</h1>
    <p class="subtitle">Sistem Informasi Inventaris Barang Kampus/Lab<br>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 4%;">No</th>
                <th style="width: 12%;">Kode</th>
                <th style="width: 15%;">Peminjam</th>
                <th style="width: 18%;">Barang</th>
                <th class="text-center" style="width: 5%;">Jml</th>
                <th style="width: 10%;">Tgl Pinjam</th>
                <th style="width: 10%;">Tgl Kembali Rencana</th>
                <th style="width: 10%;">Tgl Kembali Aktual</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 8%;">Disetujui</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->kode }}</td>
                    <td>{{ $p->user->name ?? '-' }}</td>
                    <td>{{ $p->barang->nama ?? '-' }}</td>
                    <td class="text-center">{{ $p->jumlah }}</td>
                    <td class="text-center">{{ $p->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                    <td class="text-center">{{ $p->tanggal_kembali_rencana?->format('d/m/Y') ?? '-' }}</td>
                    <td class="text-center">{{ $p->tanggal_kembali_aktual?->format('d/m/Y') ?? '-' }}</td>
                    <td class="text-center">
                        <span class="status status-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td class="text-center">{{ $p->approvedBy->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Informasi Inventaris</p>
    </div>
</body>
</html>