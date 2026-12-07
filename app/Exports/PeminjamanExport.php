<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Database\Eloquent\Builder;

class PeminjamanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Kode', 'Peminjam', 'Barang', 'Lokasi', 'Kondisi',
            'Jumlah', 'Tgl Pinjam', 'Tgl Kembali Rencana', 'Tgl Kembali Aktual',
            'Status', 'Keperluan', 'Disetujui Oleh', 'Tgl Disetujui', 'Catatan'
        ];
    }

    public function map($p): array
    {
        return [
            $p->kode,
            $p->user->name ?? '-',
            $p->barang->nama ?? '-',
            $p->barang->lokasi->nama ?? '-',
            $p->barang->kondisi->nama ?? '-',
            $p->jumlah,
            $p->tanggal_pinjam?->format('d/m/Y') ?? '-',
            $p->tanggal_kembali_rencana?->format('d/m/Y') ?? '-',
            $p->tanggal_kembali_aktual?->format('d/m/Y') ?? '-',
            ucfirst($p->status),
            $p->keperluan ?? '-',
            $p->approvedBy->name ?? '-',
            $p->approved_at?->format('d/m/Y H:i') ?? '-',
            $p->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4472C4']], 'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, 'B' => 25, 'C' => 30, 'D' => 20, 'E' => 20,
            'F' => 10, 'G' => 15, 'H' => 20, 'I' => 20, 'J' => 15,
            'K' => 30, 'L' => 20, 'M' => 20, 'N' => 30,
        ];
    }
}