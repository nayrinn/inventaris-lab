<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MutasiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query->latest('tanggal')->latest('id')->get();
    }

    public function headings(): array
    {
        return ['Kode', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Lokasi Asal', 'Lokasi Tujuan', 'Kondisi Lama', 'Kondisi Baru', 'Petugas', 'Keterangan'];
    }

    public function map($m): array
    {
        return [
            $m->kode,
            $m->tanggal?->format('d/m/Y') ?? '-',
            $m->barang->kode ?? '-',
            $m->barang->nama ?? '-',
            $m->lokasiAsal->nama ?? '-',
            $m->lokasiTujuan->nama ?? '-',
            $m->kondisiLama->nama ?? '-',
            $m->kondisiBaru->nama ?? '-',
            $m->user->name ?? '-',
            $m->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4472C4']], 'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']]],
        ];
    }

    public function columnWidths(): array
    {
        return ['A' => 22, 'B' => 14, 'C' => 14, 'D' => 32, 'E' => 20, 'F' => 20, 'G' => 16, 'H' => 16, 'I' => 22, 'J' => 32];
    }
}
