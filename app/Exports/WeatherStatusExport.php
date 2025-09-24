<?php

namespace App\Exports;

use App\Models\Device;
use App\Models\WeatherStatus;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class WeatherStatusExport implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
{
    public $from;
    public $to;
    public $deviceId;
    protected $deviceLabel;

    public function __construct($from, $to, $deviceId = '')
    {
        $this->from = $from;
        $this->to = $to;
        $this->deviceId = $deviceId ?: '';

        $device = $this->deviceId ? Device::find($this->deviceId) : null;
        $this->deviceLabel = $device
            ? "{$device->code} — {$device->location_name}"
            : 'All Devices';
    }

    public function collection()
    {
        return WeatherStatus::with('device')
            ->when($this->from, fn($q) => $q->whereDate('recorded_at', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('recorded_at', '<=', $this->to))
            ->when($this->deviceId, fn($q) => $q->where('device_id', $this->deviceId)) // ✅ device filter
            ->orderByDesc('recorded_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Recorded At',
            'Device Name',
            'Temperature Avg',
            'Temperature Status',
            'Humidity Avg',
            'Humidity Status',
            'PM2.5 Avg',
            'PM2.5 Status',
            'CO Avg',
            'CO Status',
            'Methane Avg',
            'Methane Status',
            'Sound Avg',
            'Sound Status',
            'Multiple Gas Avg',
            'Multiple Gas Status',
            'Overall Status',
        ];
    }

    // Safe label helper: works for enums, objects, scalars, null
    private function label($e): string
    {
        if ($e === null)
            return 'N/A';

        // PHP enums
        if ($e instanceof \UnitEnum) {
            return $e->name ?? (property_exists($e, 'value') ? (string) $e->value : 'N/A');
        }

        if (is_object($e)) {
            if (method_exists($e, 'toString'))
                return $e->toString();
            if (method_exists($e, '__toString'))
                return (string) $e;
            return (string) $e;
        }

        // string / int / float / bool
        if (is_bool($e))
            return $e ? 'true' : 'false';
        return (string) $e;
    }

    public function map($status): array
    {
        return [
            $status->recorded_at?->format('Y-m-d H:i'),
            // ✅ your Device model uses 'location_name'
            $status->device->location_name ?? 'N/A',

            $status->temperature_avg,
            $this->label($status->temperature_status),

            $status->humidity_avg,
            $this->label($status->humidity_status),

            $status->pm2_5_avg,
            $this->label($status->pm2_5_status),

            $status->co_avg,
            $this->label($status->co_status),

            $status->methane_avg,
            $this->label($status->methane_status),

            $status->sound_avg,
            $this->label($status->sound_status),

            $status->multiple_gas_avg,
            $this->label($status->multiple_gas_status),

            $this->label($status->overall_status),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->insertNewRowBefore(1);
                $sheet->mergeCells('A1:R1');
                $sheet->setCellValue(
                    'A1',
                    "Weather Status Report | From: {$this->from} To: {$this->to} | Device: {$this->deviceLabel}"
                );
                $sheet->getStyle('A1:R1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->getStyle('A2:R2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $lastRow = $sheet->getHighestRow();
                for ($row = 3; $row <= $lastRow; $row++) {
                    $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("C{$row}:R{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }
            }
        ];
    }
}
