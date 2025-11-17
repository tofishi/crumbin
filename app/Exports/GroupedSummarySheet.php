<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class GroupedSummarySheet implements FromArray, WithTitle, WithStyles, WithColumnWidths, WithColumnFormatting, WithEvents
{
    protected $rows;

    public function __construct(array $rows)
    {
        foreach ($rows as &$row) {
            for ($i = 1; $i <= 7; $i++) { // Columns B (1) to H (7)
                if (!isset($row[$i]) || $row[$i] === '' || $row[$i] === null) {
                    $row[$i] = 0.00;
                } 
            }
        }
    
        $this->rows = $rows;
    }
    

    public function array(): array
    {
        return $this->rows;
    }

    public function title(): string
    {
        return 'Pivot';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                foreach ($this->rows as $index => $row) {
                    $rowNumber = $index + 1;

                    // Only format column B (e.g., B3, B4, etc.) if it's not a GL Account value
                    if ($this->shouldApplyCurrencyFormat($row)) {
                        $sheet->getStyle("B{$rowNumber}")
                              ->getNumberFormat()
                              ->setFormatCode('#,##0.00');
                    }
                }
            },
        ];
    }

    protected function shouldApplyCurrencyFormat(array $row): bool
    {
        // Skip formatting if the row represents a GL Account row
        // You can also add more precise checks here
        if (isset($row[0]) && is_numeric($row[0]) && isset($row[1])) {
            // Row like: [1, '4003', 200.00, 'Booking fee']
            return false;
        }

        return true;
    }
    
    public function styles(Worksheet $sheet)
    {
        $styles = [];

        // Find the header row
        $startRow = 0;
        foreach ($this->rows as $i => $row) {
            if (isset($row[0]) && $row[0] === 'Entry into Sage as Invoice') {
                $startRow = $i + 1;
                break;
            }
        }

        $endRow = count($this->rows);

        // Yellow styling for all rows after the header
        $styles["A{$startRow}:D{$endRow}"] = [
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFF00'],
            ],
            'borders' => [
                'top' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],

                'right' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];

        // Header styles
        $styles['A1'] = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'CDD4D6'],
            ],
        ];

        $styles['B1:H1'] = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '39535E'],
            ],
        ];

        // Conditional red background
        $redConditions = [
            'Recognized revenue: previously collected',
            'Deferred revenue: collected',
            'Recognized revenue: collected',
            'Grand Total',
        ];

        foreach ($this->rows as $index => $row) {
            $excelRow = $index + 1;

            if (isset($row[0]) && in_array(trim($row[0]), $redConditions, true)) {
                $styles["A{$excelRow}:H{$excelRow}"] = [
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'CDD4D6'], // Red
                    ],
                    'font' => [
                        'color' => ['rgb' => '000000'],
                        'bold' => true,
                    ],

                ];
            }
        }
        $redCodes = ['6009', '6029', '2303', '5002'];
        $last4000Index = null;
        // First, find the last occurrence of 4000
        foreach ($this->rows as $index => $row) {
            if (isset($row[0]) && trim($row[0]) === '4000') {
                $last4000Index = $index;
            }
        }

        foreach ($this->rows as $index => $row) {
            $excelRow = $index + 1;
            $code = isset($row[0]) ? trim($row[0]) : null;

            if (in_array($code, $redCodes, true)) {
                // Red background for specific codes
                $styles["B{$excelRow}"] = [
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FF0000'], // Red
                    ],
                    'font' => [
                        'color' => ['rgb' => 'FFFFFF'],
                        'bold' => true,
                    ],
                ];
            }

            if ($index === $last4000Index) {
                // Blue background for the last 4000
                $styles["B{$excelRow}"] = [
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0000FF'], // Blue
                    ],
                    'font' => [
                        'color' => ['rgb' => 'FFFFFF'],
                        'bold' => true,
                    ],
                ];
            }
        }

        return $styles;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35, // 45 is = euql to300px equivalent
            'B' => 25,
            'C' => 20,
            'D' => 35,
            'E' => 30,
            'F' => 30,
            'G' => 30,
            'H' => 20,
        ];
    }
    // below for the number format 
    public function columnFormats(): array
    {
        return [
            // 'B' => NumberFormat::FORMAT_CURRENCY_USD,
            'C' => NumberFormat::FORMAT_CURRENCY_USD, // "$1,234.56"
            'D' => NumberFormat::FORMAT_CURRENCY_USD,
            'E' => NumberFormat::FORMAT_CURRENCY_USD,
            'F' => NumberFormat::FORMAT_CURRENCY_USD,
            'G' => NumberFormat::FORMAT_CURRENCY_USD,
            'H' => NumberFormat::FORMAT_CURRENCY_USD,

        ];
    }
}
