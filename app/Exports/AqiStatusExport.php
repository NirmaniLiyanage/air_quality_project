<?php

namespace App\Exports;

use App\Models\WeatherStatus;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;


class AqiStatusExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
{
    public $from;
    public $to;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        return WeatherStatus::with('device')
            ->when($this->from, fn($q) => $q->whereDate('recorded_at', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('recorded_at', '<=', $this->to))
            ->orderByDesc('recorded_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Recorded At',
            'Device Name',
            'PM2.5 AQI',
            'CO AQI',
            'Overall AQI',
            'Status',
        ];
    }

    public function map($item): array
    {
        return [
            $item->recorded_at->format('Y-m-d H:i'),
            $item->device->name ?? 'N/A',
            $item->pm2_5_aqi,
            $item->co_aqi,
            $item->overall_aqi,
            $item->overall_status->name ?? 'N/A',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1);
                $sheet->mergeCells('A1:F1');
                $sheet->setCellValue('A1', 'AQI Status Report | From: ' . $this->from . ' To: ' . $this->to);
                $sheet->getStyle('A1:F1')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle('A2:F2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
            }
        ];
    }
}
