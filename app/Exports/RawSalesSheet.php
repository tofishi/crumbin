<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RawSalesSheet implements FromArray, WithTitle, WithColumnFormatting
{
    private array $rows;
    private string $locationName;

    public function __construct(array $rows, string $locationName)
    {
  

        $this->rows = $rows;
        $this->locationName = $locationName;
    }
    
    public function array(): array
    {
        return $this->rows;
    }

    public function title(): string
    {
        return "Daily-Sales-by-Item---" . $this->locationName . '-';
    }

    public function columnFormats(): array
    {
        return [
            'I' => NumberFormat::FORMAT_CURRENCY_USD,
            'J' => NumberFormat::FORMAT_CURRENCY_USD,
            'K' => NumberFormat::FORMAT_CURRENCY_USD,
            'L' => NumberFormat::FORMAT_CURRENCY_USD,
            'M' => NumberFormat::FORMAT_CURRENCY_USD,
            'N' => NumberFormat::FORMAT_CURRENCY_USD,
            'R' => NumberFormat::FORMAT_CURRENCY_USD,
            'S' => NumberFormat::FORMAT_CURRENCY_USD,
            'T' => NumberFormat::FORMAT_CURRENCY_USD,
            'V' => NumberFormat::FORMAT_CURRENCY_USD,
            'Y' => NumberFormat::FORMAT_CURRENCY_USD,
        ];
    }
}
