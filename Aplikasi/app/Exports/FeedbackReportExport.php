<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class FeedbackReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    protected Collection $perClient;
    protected string $dari;
    protected string $sampai;

    public function __construct(Collection $perClient, string $dari, string $sampai)
    {
        $this->perClient = $perClient;
        $this->dari      = $dari;
        $this->sampai    = $sampai;
    }

    public function collection(): Collection
    {
        return $this->perClient;
    }

    public function headings(): array
    {
        return ['#', 'Klien', 'Tiket Dinilai', 'Rata-rata Rating', 'Baik (4-5)', 'Cukup (3)', 'Perlu Perhatian (1-2)', 'Status'];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;

        $avg = (float) $row->avg_rating;
        $status = $avg >= 4 ? 'Puas' : ($avg >= 3 ? 'Cukup' : 'Perlu Perhatian');

        return [
            $i,
            $row->client_name,
            $row->total_rated,
            $avg . ' / 5',
            $row->rating_baik,
            $row->rating_cukup,
            $row->rating_buruk,
            $status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Kepuasan Pelanggan';
    }
}
