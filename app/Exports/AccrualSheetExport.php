<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class AccrualSheetExport implements FromArray, WithTitle
{
    protected $status;
    protected $items;

    public function __construct($status, $items)
    {
        $this->status = $status;
        $this->items = $items;
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = ['Item', 'Subtotal', 'excise', 'harbor', 'bookingFee', 'salesTax'];

        foreach ($this->items as $item => $values) {
            if (in_array($item, ['_subtotal', '_excise'])) continue;

            if (!is_array($values)) continue;

            $rows[] = [
                $item,
                '$' . number_format((float)($values['subtotal'] ?? 0), 2),
                '$' . number_format((float)($values['excise'] ?? 0), 2),
                '$' . number_format((float)($values['harbor'] ?? 0), 2),
                '$' . number_format((float)($values['bookingFee'] ?? 0), 2),
                '$' . number_format((float)($values['salesTax'] ?? 0), 2)
            ];
        }

        // Add totals row
        $rows[] = [
            'Total',
            '$' . number_format($this->items['_total_subtotal'] ?? 0, 2),
            '$' . number_format($this->items['_total_excise'] ?? 0, 2),
            '$' . number_format($this->items['_harbor'] ?? 0, 2),
            '$' . number_format($this->items['_bookingFee'] ?? 0, 2),
            '$' . number_format($this->items['_salesTax'] ?? 0, 2)
        ];

        return $rows;
    }

    public function title(): string
    {
        return substr($this->status, 0, 30); // Excel title max 31 chars
    }
}
