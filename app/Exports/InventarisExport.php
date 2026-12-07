<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventarisExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Barang::with(['lokasi', 'kondisi'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Kode', 'Nama Barang', 'Spesifikasi', 'Lokasi', 'Kondisi',
            'Jumlah', 'Harga Satuan', 'Total Nilai', 'Tgl Perolehan', 'Sumber Dana', 'Catatan'
        ];
    }

    public function map($barang): array
    {
        return [
            $barang->kode,
            $barang->nama,
            $barang->spesifikasi,
            $barang->lokasi->nama ?? '-',
            $barang->kondisi->nama ?? '-',
            $barang->jumlah,
            $barang->harga_satuan ?? 0,
            $barang->jumlah * ($barang->harga_satuan ?? 0),
            $barang->tanggal_perolehan?->format('d/m/Y') ?? '-',
            $barang->sumber_dana ?? '-',
            $barang->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4472C4'], 'endColor' => ['argb' => 'FF4472C4']], 'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, 'B' => 30, 'C' => 40, 'D' => 20, 'E' => 20,
            'F' => 10, 'G' => 15, 'H' => 15, 'I' => 15, 'J' => 20, 'K' => 30,
        ];
    }
}