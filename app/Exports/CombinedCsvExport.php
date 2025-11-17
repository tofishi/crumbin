<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class CombinedCsvExport implements FromArray
{
    protected array $rows;

    /**
     * @param array $salesData
     * @param array $salesRawData
     * @param array $refundData
     * @param int $blankEntries Number of new columns to add dynamically after index 18
     */
    public function __construct(array $salesData, array $salesRawData, array $refundData, int $blankEntries)
    {
        // Normalize inputs to indexed arrays
        $salesData    = collect($salesData)->values()->all();
        $salesRawData = collect($salesRawData)->values()->all();
        $refundData   = collect($refundData)->values()->all();

        // Collect all unique keys from all arrays as headers
        $headers = collect([$salesData, $salesRawData, $refundData])
            ->flatten(1)
            ->reduce(function ($carry, $row) {
                return array_unique(array_merge($carry, array_keys((array)$row)));
            }, []);

        // Dynamically create new column names: ['new_col_1', 'new_col_2', ...]
        $newColumns = [];
        for ($i = 1; $i <= $blankEntries; $i++) {
            $newColumns[] = 'b' . $i;
        }

        // Insert new columns into header array after index 18 if any new columns exist
        $headerWithNew = $headers;
        if ($blankEntries > 0) {
            array_splice($headerWithNew, 20, 0, $newColumns);
        }

        // Function to build each row with dynamic zeros inserted
        $makeRow = function ($row) use ($headers, $blankEntries) {
            $row = (array) $row; // Cast row to array in case of stdClass or other object
            $data = [];

            // Build row maintaining header order
            foreach ($headers as $h) {
                $data[] = $row[$h] ?? '';  // Use empty string if key not present
            }

            // Insert zeros dynamically after index 18
            if ($blankEntries > 0) {
                $zeros = array_fill(0, $blankEntries, 0);
                array_splice($data, 20, 0, $zeros);
            }

            return $data;
        };

        // Prepare all rows: header + data rows
        $rows = [];
        $rows[] = $headerWithNew; // Add the header row

        foreach ($salesData as $row) {
            $rows[] = $makeRow($row);
        }
        foreach ($salesRawData as $row) {
            $rows[] = $makeRow($row);
        }
        foreach ($refundData as $row) {
            $rows[] = $makeRow($row);
        }
        // 13 Aug ✂ Remove all columns after AA (index 26, keeping only 27 columns)
        $rows = array_map(function ($row) {
            return array_slice($row, 0, 27);
        }, $rows);

        $this->rows = $rows;
    }

    /**
     * Required by FromArray interface
     *
     * @return array
     */
    public function array(): array
    {
        return $this->rows;
    }
}
