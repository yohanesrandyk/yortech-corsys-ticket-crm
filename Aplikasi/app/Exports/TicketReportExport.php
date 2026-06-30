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

class TicketReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    protected Collection $tickets;
    protected array $statuses;
    protected string $dari;
    protected string $sampai;

    public function __construct(Collection $tickets, array $statuses, string $dari, string $sampai)
    {
        $this->tickets  = $tickets;
        $this->statuses = $statuses;
        $this->dari     = $dari;
        $this->sampai   = $sampai;
    }

    public function collection(): Collection
    {
        return $this->tickets;
    }

    public function headings(): array
    {
        return ['#', 'Ticket ID', 'Client', 'Project', 'Subject', 'Pembuat', 'Handler', 'Status', 'Tanggal Buat'];
    }

    public function map($ticket): array
    {
        static $i = 0;
        $i++;

        return [
            $i,
            $ticket->ticketid,
            $ticket->client_name ?: '-',
            $ticket->project_name ?: '-',
            $ticket->subjek,
            $ticket->usercreated ?: '-',
            $ticket->nama ?: '-',
            \App\Models\Flow::labelForState(\App\Models\Flow::stateFrom($ticket->flow_action_key ?? null)),
            $ticket->created_at
                ? \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y')
                : '-',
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
        return 'Laporan Tiket';
    }
}
