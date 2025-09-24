<?php

namespace App\Exports;

use App\Models\Device;
use App\Models\SensorReading;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SensorReadingExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
{
    protected $fromDate;
    protected $toDate;
    protected $deviceId;
    protected $deviceLabel; // for title row

    public function __construct($fromDate, $toDate, $deviceId = '')
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->deviceId = $deviceId ?: '';

        $device = $this->deviceId ? Device::find($this->deviceId) : null;
        $this->deviceLabel = $device
            ? "{$device->code} — {$device->location_name}"
            : 'All Devices';
    }

    public function collection()
    {
        return SensorReading::with('device')
            ->when($this->fromDate, fn($q) => $q->whereDate('recorded_at', '>=', $this->fromDate))
            ->when($this->toDate, fn($q) => $q->whereDate('recorded_at', '<=', $this->toDate))
            ->when($this->deviceId, fn($q) => $q->where('device_id', $this->deviceId))
            ->orderByDesc('recorded_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Recorded At',
            'Device Name',
            'Temperature (°C)',
            'Humidity (%)',
            'PM2.5 (µg/m³)',
            'CO (ppm)',
            'Methane (ppm)',
            'Multiple Gas (ppm)',
            'Sound Level (dB)',
        ];
    }

    public function map($reading): array
    {
        return [
            $reading->recorded_at?->format('Y-m-d H:i:s'),
            $reading->device->location_name ?? 'N/A',
            $reading->temperature,
            $reading->humidity,
            $reading->pm2_5,
            $reading->co,
            $reading->methane,
            $reading->multiple_gas,
            $reading->sound,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Title row (now includes device)
                $sheet->insertNewRowBefore(1);
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue(
                    'A1',
                    "Sensor Readings Report | From: {$this->fromDate} To: {$this->toDate} | Device: {$this->deviceLabel}"
                );
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->freezePane('A3');

                // Header style
                $sheet->getStyle('A2:I2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $lastRow = $sheet->getHighestRow();
                for ($row = 3; $row <= $lastRow; $row++) {
                    $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("C{$row}:I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Numeric formatting
                $sheet->getStyle("C3:I{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');
            }
        ];
    }
}
