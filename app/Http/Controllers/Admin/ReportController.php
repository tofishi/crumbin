<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CombinedCsvExport;
use App\Exports\GroupedSummarySheet;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Support\Facades\Response;
use App\Exports\MultiSheetExport;
use App\Models\AffiliateException;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
// added by MTS below
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
// aded by MTS above
use App\Models\Item;
use App\Models\ReportsLog;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
 use Symfony\Component\HttpFoundation\StreamedResponse;
 use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
 use App\Exports\RawSalesSheet;

class ReportController extends Controller
{



    public function report()
    {

         $exId =  Report::orderBy('id','DESC')->first();
   
        if(!$exId) {
            $exId = 1;
        } else {
            $exId = $exId->id+1;
        }   
    
        $locations =  Location::get();
        return view('admin.reports.create', compact('locations','exId'));
    }


   public function getInvoiceNumber(Request $request)
{
    $locationId = $request->query('location_id');
    $date = $request->query('posting_date');
 $locations =  Location::findOrFail($locationId);
    if (!$locationId || !$date) {
        return response()->json(['message' => 'Location and date are required'], 400);
    }

    $existing = DB::table('reports')
        ->where('location_id', $locationId)
        ->whereDate('posting_date', $date)
        ->orderByDesc('invoice_order')
        ->first();

    if ($existing) {
        $nextOrder = ($existing->invoice_order ?? 0) + 1;
    } else {
        $nextOrder = 1;
    }
    $locationName = strtoupper(str_replace(' ', '', $locations->name));

// $invoice_number = 'INV-' . $locations->name . '-' . date('m/d/Y', strtotime($date)) . '-' . str_pad($nextOrder, 3, '0', STR_PAD_LEFT);
$invoice_number = $locationName  .date('mdY', strtotime($date)) .   $nextOrder;
    return response()->json(['invoice_number' => $invoice_number,'invoice_order' => $nextOrder]);
}




    public function reportLogs()
    {

                    $logs = DB::table('reports')
    ->join('locations', 'reports.location_id', '=', 'locations.id')
    ->select('reports.*', 'locations.name as location_name')
    ->orderBy('reports.id', 'DESC')
        ->get();
        return view('admin.reports.index', compact('logs'));
    }
    public function summary($id)
    {

        $id = Crypt::decrypt($id);

  
        $logs = DB::table('reports')
    ->join('locations', 'reports.location_id', '=', 'locations.id')
    ->select('reports.*', 'locations.name as location_name')
    ->where('reports.id', $id)
    ->first();

        return view('admin.reports.summary', compact('logs'));
    }
    public function saveReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location_id'       => 'required|exists:locations,id',
            'posting_date'      => 'required|date_format:Y-m-d',
            'payout_id'         => 'required|numeric',
            'customer_id'       => 'required|string',
            'invoice_number'    => 'required|string',
            'net_fee'           => 'required|numeric',
            'sales_report'      => 'required|file|mimetypes:text/plain,text/csv,application/csv,application/vnd.ms-excel|max:5120',
            'payout_report'     => 'required|file|mimetypes:text/plain,text/csv,application/csv,application/vnd.ms-excel|max:5120',
    
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

$net_fee = -(abs((float) $request->input('net_fee')));
        $posting_date = $request->input('posting_date');
        
        $location_id = $request->input('location_id');


        $salesReportFile = $request->file('sales_report');
        $payoutReportFile = $request->file('payout_report');
        // Validation starts here - by MTS 01 Aug

        // Step 1: Validate Sales Report File Format 
        $response = $this->checkCsvValidation($salesReportFile);
        if ($response) {
          return $response; // Validation failed
        }

        // Step 2: Validate Sales Report Column Indexes
        $response = $this->checkCsvIndexValidation($salesReportFile);
        if ($response) {
            //return $response; // Validation failed
        }

        // Step 3: Validate Payout Report File Format
        $response = $this->checkCsvValidation($payoutReportFile);
        if ($response) {
            //return $response; // Validation failed
        }
        // Validation starts here - by MTS 01 Aug




        $salesReportPath = $salesReportFile->storeAs(
            'reports/sales',
            time() . '_' . $salesReportFile->getClientOriginalName(),
            'private'
        );



        if ($request->hasFile('payout_report')) {
            $payoutReportPath = $payoutReportFile->storeAs(
                'reports/payout',
                time() . '_' . $payoutReportFile->getClientOriginalName()
            );
            $payoutReportFullPath = Storage::disk('private')->path($payoutReportPath);
        }else{
            $payoutReportPath = '';
            $payoutReportFullPath = '';
            
        }

        $refundReportPaths = [];
        if ($request->hasFile('refund_reports')) {
            foreach ($request->file('refund_reports') as $file) {
                $refundReportPaths[] = $file->storeAs('reports/refund', $file->getClientOriginalName());
            }
        }


        $salesReportFullPath = Storage::disk('private')->path($salesReportPath);

        if (!file_exists($salesReportFullPath)) {
            return response()->json(['error' => 'Sales report file not found.'], 500);
        }

        if (!file_exists($payoutReportFullPath)) {
            return response()->json(['error' => 'Payout report file not found.'], 500);
        }



      
        $reports = new Report();
        $reports->sales_report = basename($salesReportPath);
        $reports->payout_report = basename($payoutReportPath);
        $reports->refund_report = implode(',', array_map('basename', $refundReportPaths));
        $reports->pivot_group_report = null;
        $reports->customer_id = $request->customer_id;
        $reports->invoice_number = $request->invoice_number;
        $reports->posting_date = $request->posting_date;
        $reports->payout_id = $request->payout_id;
        $reports->net_fee = $request->net_fee;
        $reports->location_id = $request->location_id;
        $reports->invoice_order = $request->invoice_order;
        $reports->save();
        
        $salesRawData = $this->processRawSalesData($salesReportPath, $posting_date);
        // if(count($salesRawData)==0) {
        //     return response()->json([
        //         'status' => 'error',
        //         'title' => '⚠️ Posting Date and Sales report is not matching',
        //         'message' => 'In sales report.',
        //     ], 422);

        // }

                 $PayoutDataData = $this->validatPayoutReportData($payoutReportPath, $posting_date);
        if(count($PayoutDataData)==0) {
            return response()->json([
                'status' => 'error',
                'title' => '⚠️ Posting Date and Payout report is not matching',
                'message' => 'In payout report.',
            ], 422);

        }

        if($payoutReportPath != '') {
            $salesData = $this->processSalesData($payoutReportPath,$salesReportPath);
            if(!is_array($salesData) && $salesData == 'stop') {
                return response()->json([
                    'status' => 'error',
                    'title' => '⚠️ Records Missing',
                    'message' => 'In payout report.',
                ], 422);
    
            }
            $refundData = $this->processSalesData($payoutReportPath,$salesReportPath,'refunds');
            if(!is_array($refundData) && $refundData == 'stop') {
                return response()->json([
                    'status' => 'error',
                    'title' => '⚠️ Refund Records Missing',
                    'message' => 'In payout report.',
                ], 422);
    
            } 

            $filename = 'reports/output/combined_' . time() . '.csv';
            
            $locationDataCheck = Location::findOrFail($request->location_id);
            $blankEntries = $locationDataCheck->tax_columns;
            //Excel::store(new CombinedCsvExport($salesData, $salesRawData, $refundData), $filename, 'private');
            Excel::store(new CombinedCsvExport($salesData, $salesRawData, $refundData,$blankEntries), $filename, 'private', \Maatwebsite\Excel\Excel::CSV);

            //dd("done");

            $payoutRefunds = $this->processPayoutReport($payoutReportPath);
            $payoutData = $this->processSalesData($payoutReportPath, $salesReportPath, 'refunds');

            //dd($payoutData);
        }

        //  $response = $this->checkCsvValidationColumn($filename);
        // if ($response) {
        //   return $response; 
        // }
        /*
        $salesDataFinal = $this->exportGroupedSummary($salesReportPath, $reports, $net_fee, $posting_date, $location_id ,$payoutRefunds, $payoutData,$filename);

        return response()->json([
            'status' => true,
            'message' => 'User created and welcome email sent.',
            'redirect' => route('summary', encrypt($reports->id)),

        ], 201);
        */
        try {
            $salesDataFinal = $this->exportGroupedSummary(
                $salesReportPath, $reports, $net_fee, 
                $posting_date, $location_id, 
                $payoutRefunds, $payoutData, $filename
            );

            return response()->json([
                'status'   => true,
                'message'  => '',
                'redirect' => route('summary', encrypt($reports->id)),
            ], 201);

        } catch (\RuntimeException $e) {
            [$title, $message] = explode('|', $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'title'   => $title,
                'message' => $message
            ], 422);
        }
    }

    // below  code read csv from  
    private function readCsv($filePath)
    {
        $data = [];
        $header = null;

        if (!file_exists($filePath) || !is_readable($filePath)) {
            return $data;
        }

        if (($handle = fopen($filePath, 'r')) !== false) {
            while (($row = fgetcsv($handle, 5000, ',')) !== false) {
                // Skip empty lines
                if (empty(array_filter($row))) {
                    continue;
                }
                // Treat a line with 10+ non-empty cells as the real header
                if (!$header && count(array_filter($row)) >= 10) {
                    $header = $row;
                    continue;
                }
                // Skip rows that don't match header length
                if ($header && count($row) === count($header)) {
                    $data[] = array_combine($header, $row);
                }
            }

            fclose($handle);
        }

        return $data;
    }

    public function readDailySalesCsv()
    {
        $path = storage_path('app/private/reports/Daily sales report_1.csv');
        $outputPath = storage_path('app/private/reports/summary_output.csv');


        if (!file_exists($path)) {
            return response()->json(['error' => 'CSV file not found.'], 404);
        }

        $file = fopen($path, 'r');

        if (!$file) {
            return response()->json(['error' => 'Failed to open CSV file.'], 500);
        }
        //$handle = fopen($path, 'r');
        $header = null;
        $data = [];

        $rowCount = 0;
        $header = [];
        $data = [];


        // Read first line and discard it (row 1 - title)
        fgetcsv($file); // Skip row 1

        // Read second line as header (row 2)
        $header = fgetcsv($file);

        // Read remaining rows (starting from row 3)
        while (($row = fgetcsv($file)) !== false) {
            // Ignore empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            // Only add row if it matches header length
            if (count($row) === count($header)) {
                $data[] = array_combine($header, $row);
            }
        }

        fclose($file);

        // GROUP and SUM data
        $summary = [];
        if (!empty($data)) {
            array_pop($data); // Removes the last row from the data array
        }
        foreach ($data as $row) {
            $status = trim($row['Accrual status']);
            $item = trim(preg_replace('/\s*\[.*?\]/', '', $row['Item']));
            $gross = floatval(str_replace(['$', ','], '', $row['Net']));

            if (!isset($summary[$status])) {
                $summary[$status] = [];
            }

            if (!isset($summary[$status][$item])) {
                $summary[$status][$item] = 0;
            }

            $summary[$status][$item] += $gross;

            // Track total per accrual
            $summary[$status]['_total'] = ($summary[$status]['_total'] ?? 0) + $gross;
        }

        // Now generate CSV string
        $csvLines = [];
        $csvLines[] = ['Row Labels', 'Sum of Subtotal Paid'];

        foreach ($summary as $status => $items) {
            // Add parent row (total)
            $total = $items['_total'];
            $csvLines[] = [
                $status,
                $total < 0 ? '($' . number_format(abs($total), 2) . ')' : '$' . number_format($total, 2)
            ];

            // Add each child row
            foreach ($items as $item => $amount) {
                if ($item === '_total') continue;
                $csvLines[] = [
                    $item,
                    $amount < 0 ? '($' . number_format(abs($amount), 2) . ')' : '$' . number_format($amount, 2)
                ];
            }
        }

        //  Add Grand Total at the end
        $grandTotal = array_reduce($summary, function ($carry, $items) {
            return $carry + ($items['_total'] ?? 0);
        }, 0);
        $csvLines[] = ['Grand Total', $grandTotal < 0 ? '($' . number_format(abs($grandTotal), 2) . ')' : '$' . number_format($grandTotal, 2)];


        // Convert array to CSV
        $output = fopen('php://temp', 'r+');
        foreach ($csvLines as $line) {
            fputcsv($output, $line);
        }
        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        // Return CSV as download
        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="grouped_summary.csv"',
        ]);
    }

    // public function processPayoutReport($payoutReportPath)
    // {
    //     if (Storage::disk('private')->exists($payoutReportPath)) {
    //         $file = Storage::disk('private')->path($payoutReportPath);
    //     } else {
    //         dd("not found");
    //     }

    //     $rows = [];
    //     $afterRefunds = false;
    //     $skippedNextHeader = false;

    //     if (($handle = fopen($file, 'r')) !== false) {
    //         while (($row = fgetcsv($handle, 5000, ',')) !== false) {
    //             $row = array_map('trim', $row);

    //             // Skip completely empty rows
    //             if (empty(array_filter($row))) {
    //                 continue;
    //             }

    //             // Detect the "Refunds" row
    //             if (!$afterRefunds && stripos(implode('', $row), 'Refunds') !== false) {
    //                 $afterRefunds = true;
    //                 continue; // Skip the "Refunds" heading
    //             }

    //             // Skip the header row that immediately follows the "Refunds" row
    //             if ($afterRefunds && !$skippedNextHeader) {
    //                 $skippedNextHeader = true;
    //                 continue; // Skip the actual column headers
    //             }

    //             // Collect only refund data rows
    //             if ($afterRefunds && $skippedNextHeader) {
    //                 $rows[] = $row;
    //             }
    //         }
    //         fclose($handle);
    //     }


    //     return $rows;
       
    // }
    
    public function processPayoutReport($payoutReportPath)
{
    if (!Storage::disk('private')->exists($payoutReportPath)) {
        // Instead of dd(), throw Exception or return empty array
        // throw new \Exception('File not found');
        return [];
    }

    $file = Storage::disk('private')->path($payoutReportPath);

    $rows = [];
    $afterRefunds = false;
    $skippedNextHeader = false;

    if (($handle = fopen($file, 'r')) !== false) {
        while (($row = fgetcsv($handle)) !== false) {
            // Trim whitespace from each cell
            $row = array_map('trim', $row);

            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            // Check if first cell contains "Refunds" (case-insensitive)
            // Adjust the column index if "Refunds" is in some other column
            if (!$afterRefunds && isset($row[0]) && stripos($row[0], 'Refunds') !== false) {
                $afterRefunds = true;
                continue; // Skip the "Refunds" heading itself
            }

            // After detecting "Refunds", skip the immediate next header row
            if ($afterRefunds && !$skippedNextHeader) {
                $skippedNextHeader = true;
                continue; // Skip the header row
            }

            // From now on, collect all rows as refund data
            if ($afterRefunds && $skippedNextHeader) {
                $rows[] = $row;
            }
        }
        fclose($handle);
    }

    return $rows;
}


    public function processSalesData($payoutReportPath, $salesReportPath, $source = "default")
    {
        // 1. Get full path of payout report
        if (Storage::disk('private')->exists($payoutReportPath)) {
            $payoutFile = Storage::disk('private')->path($payoutReportPath);
        } else {
            dd("Payout file not found");
        }

        // 2. Get full path of sales report
        if (Storage::disk('private')->exists($salesReportPath)) {
            $salesFile = Storage::disk('private')->path($salesReportPath);
        } else {
            dd("Sales report file not found");
        }

        $paymentIds = [];
        $rowCount = 0;
        $collecting = $source === 'refunds' ? false : true; // Start collecting immediately if default

        // === Step 1: Read payout file and extract Payment IDs ===
        if (($handle = fopen($payoutFile, 'r')) !== false) {
            while (($row = fgetcsv($handle, 5000, ',')) !== false) {
                $row = array_map('trim', $row);
                $rowCount++;

                if ($rowCount <= 2) continue; // Skip first 2 rows

                if (stripos($row[0] ?? '', 'Refunds') !== false) {
                    if ($source === 'default') {
                        break; // stop if source is default
                    } elseif ($source === 'refunds') {
                        $collecting = true;
                        continue; // skip the 'Refunds' row itself
                    }
                }

                if ($collecting && !empty($row[0])) {
                    $paymentIds[] = $row[0];
                }
            }
            fclose($handle);
        }

        // === Step 2: Read sales file and find matching rows ===
        $matchedRows = [];
        $header = [];

        if (($handle = fopen($salesFile, 'r')) !== false) {
            $rowCount = 0;

            while (($row = fgetcsv($handle, 5000, ',')) !== false) {
                $row = array_map('trim', $row);
                $rowCount++;

                if ($rowCount <= 1) continue; // skip first line (probably report metadata)

                if (empty($header)) {
                    $header = $row;
                    continue;
                }

                $rowAssoc = array_combine($header, $row);
                if (!$rowAssoc) continue;

                $column7Value = $row[6] ?? null;
                if ($column7Value && in_array($column7Value, $paymentIds)) {
                    $matchedRows[] = $rowAssoc;
                }
            }

            fclose($handle);
        }
        if($source == 'refunds') {
            $idsToCheck = array_filter($paymentIds, function ($id) {
                return stripos($id, 'Refund ID') === false;
            });
            
            // 2. Extract all refund IDs from matchedRows
            $existingIds = array_column($matchedRows, 'Payment or Refund ID');
            
            // 3. Check if all refund IDs exist
            $allMatched = !array_diff($idsToCheck, $existingIds);
            //dd($idsToCheck,$existingIds,$allMatched);
            if (!$allMatched) {
                return 'stop';
            }
            
        }

        else if(count($paymentIds) != count($matchedRows) && $source == 'default')
        {
            return 'stop';
        }
        
        //dd($paymentIds,$matchedRows);
        return $matchedRows;
    }


    // public function processRawSalesData($salesReportPath, $posting_date)
    // {
    //             if (Storage::disk('private')->exists($salesReportPath)) {
    //                 $path = Storage::disk('private')->path($salesReportPath);
    //             } else {
    //                 dd("not found");
    //             }


    //             $filtered = [];

    //             if (($handle = fopen($path, 'r')) !== false) {

    //                 //  Skip first row (e.g. "Payments")
    //                 fgetcsv($handle);

    //                 //  Second row is the header
    //                 $headers = fgetcsv($handle);
    //                 if (!$headers) {
    //                     fclose($handle);
    //                     return [];
    //                 }

    //                 while (($row = fgetcsv($handle, 5000, ',')) !== false) {

    //                     // Stop if we reached the "Refunds" block (optional – keep if your file has it)
    //                     if (isset($row[0]) && stripos($row[0], 'Refunds') !== false) {
    //                         break;
    //                     }

    //                     // Skip malformed rows
    //                     if (count($row) !== count($headers)) {
    //                         continue;
    //                     }

    //                     $record = array_combine($headers, $row);

    //                     $paymentType   = trim($record['Payment type'] ?? '');
    //                     $accrualStatus = trim($record['Accrual status'] ?? '');
    //                     $availability  = trim($record['Availability'] ?? '');

    //                     // Clean the availability to just a date (remove the "at HH:MM ..." part)
    //                     // Example: "4/30/25 at 2:49 AM" -> "2025-04-30"
    //                     $cleanedAvailability = preg_replace('/\sat.*/i', '', $availability); // remove " at ..."
    //                     $availabilityDate = date('Y-m-d', strtotime($cleanedAvailability));

    //                     if (
    //                         strcasecmp($paymentType, 'Credit card') === 0 &&
    //                         $accrualStatus === 'Recognized revenue: previously collected' &&
    //                         $availabilityDate === $posting_date
    //                     ) {
    //                         $filtered[] = $record;
    //                     }
    //                 }

    //                 fclose($handle);
    //             }
    //             return $filtered;
    //     }

        public function validatPayoutReportData($salesReportPath, $posting_date)
{
    if (!Storage::disk('private')->exists($salesReportPath)) {
        // Return empty or throw exception as per your app needs
        return [];
    }
    $path = Storage::disk('private')->path($salesReportPath);

    $filtered = [];

    // Normalize posting date to Y-m-d
    $postingDateNormalized = date('Y-m-d', strtotime($posting_date));

    if (($handle = fopen($path, 'r')) !== false) {

        // Skip first row (e.g., "Payments" text header)
        fgetcsv($handle);

        // Get headers
        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return [];
        }

        // Remove BOM if present on first header column
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        while (($row = fgetcsv($handle, 0, ',')) !== false) {

            if (isset($row[0]) && stripos($row[0], 'Refunds') !== false) {
                // Reached refunds section, stop reading further
                break;
            }

            // Skip rows with column count mismatch
            if (count($row) !== count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);
        $dateValue = trim($row[5] ?? '');

            

            $availabilityDate = null;
            if (!empty($dateValue)) {
                // Remove " at HH:MM ..." part
                $cleanedAvailability = preg_replace('/\sat.*/i', '', $dateValue);
                $timestamp = strtotime($cleanedAvailability);
                if ($timestamp !== false) {
                    $availabilityDate = date('Y-m-d', $timestamp);
                }
            }

            // Apply filters
            if (
                $availabilityDate === $postingDateNormalized
            ) {
                $filtered[] = $record;
            }
        }

        fclose($handle);
    }

    return $filtered;
}


    public function processRawSalesData($salesReportPath, $posting_date)
{
    if (!Storage::disk('private')->exists($salesReportPath)) {
        // Return empty or throw exception as per your app needs
        return [];
    }
    $path = Storage::disk('private')->path($salesReportPath);

    $filtered = [];

    // Normalize posting date to Y-m-d
    $postingDateNormalized = date('Y-m-d', strtotime($posting_date));

    if (($handle = fopen($path, 'r')) !== false) {

        // Skip first row (e.g., "Payments" text header)
        fgetcsv($handle);

        // Get headers
        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            return [];
        }

        // Remove BOM if present on first header column
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        while (($row = fgetcsv($handle, 0, ',')) !== false) {

            if (isset($row[0]) && stripos($row[0], 'Refunds') !== false) {
                // Reached refunds section, stop reading further
                break;
            }

            // Skip rows with column count mismatch
            if (count($row) !== count($headers)) {
                continue;
            }

            $record = array_combine($headers, $row);

            $paymentType = trim($record['Payment type'] ?? '');
            $accrualStatus = trim($record['Accrual status'] ?? '');
            $availability = trim($record['Availability'] ?? '');

            $availabilityDate = null;
            if (!empty($availability)) {
                // Remove " at HH:MM ..." part
                $cleanedAvailability = preg_replace('/\sat.*/i', '', $availability);
                $timestamp = strtotime($cleanedAvailability);
                if ($timestamp !== false) {
                    $availabilityDate = date('Y-m-d', $timestamp);
                }
            }

            // Apply filters
            if (
                strcasecmp($paymentType, 'Credit card') === 0 &&
                $accrualStatus === 'Recognized revenue: previously collected' &&
                $availabilityDate === $postingDateNormalized
            ) {
                $filtered[] = $record;
            }
        }

        fclose($handle);
    }

    return $filtered;
}




public function exportGroupedSummary(
            $salesReportPath,
            $reports,
            $net_fee,
            $posting_date,
            $location_id,
            $payoutRefunds,
            $payoutRows,
            $combinedReportPath
            )
 {
            // Check file existence
            if (!Storage::disk('private')->exists($combinedReportPath)) {
                return response()->json(['error' => 'File not found.'], 404);
            }
            $file = Storage::disk('private')->path($combinedReportPath);

            // Load reference data
            $glCodes = Item::where('location_id', $location_id)
                ->get()
                ->mapWithKeys(function ($item) {
                    $key = trim($item->name) ?: trim($item->name);
                    return [$key => $item->gl_code];
                });
               
            $glCodes_sub = Item::where('location_id', $location_id)
            ->get()
            ->mapWithKeys(function ($item) {
                $key = trim($item->sub_name) ?: trim($item->sub_name);
                return [$key => $item->gl_code];
            });

            $affiliates = AffiliateException::where('location_id', $location_id)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        $item->value => [
                            'glcode' => $item->glcode,
                            'department' => $item->department,
                        ]
                    ];
                });

            $codes = Item::where('location_id', $location_id)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        $item->gl_code => [
                            'location_code' => $item->location_code,
                            'department_code' => $item->department_code,
                        ]
                    ];
                });

            // Open CSV
            $handle = fopen($file, 'r');
            if (!$handle) {
                return response()->json(['error' => 'Cannot open file.'], 500);
            }

            $headers = fgetcsv($handle); // Read header row
            
                $excise_column = $headers[18];
                $harbor_column =$headers[19];
                $bookingFee_column = $headers[21];
                $salesTax_column = $headers[23];
            $data = [];
            $rowIndex = 0;
            while (($row = fgetcsv($handle)) !== false) {
                if (empty(array_filter($row))) continue; // Skip empty rows

                // If first data row, skip because you already read headers
                // if ($rowIndex === 0) {
                //     $rowIndex++;
                //     continue;
                // }

                // Filter by "Payment type" column (2nd column, index 1)
                if (trim(strtolower($row[1] ?? '')) !== 'credit card') {
                    $rowIndex++;
                    continue;
                }

                // Helper closure to parse currency strings (handle parenthesis for negative values)
                $parseCurrency = function ($value) {
                    $value = trim($value);
                    if (preg_match('/^\((.*?)\)$/', $value, $matches)) {
                        $value = '-' . str_replace(['$', ',', ' '], '', $matches[1]);
                    } else {
                        $value = str_replace(['$', ',', ' '], '', $value);
                    }
                    return floatval($value);
                };

                $item = trim(preg_replace('/\s*\[.*?\]/', '', $row[0]));
                $status = trim($row[3]);
                $affiliate = trim($row[2]);

                $subTotal = $parseCurrency($row[17]);
                $excise = $parseCurrency($row[18]);
                $harbor = $parseCurrency($row[19]);
                $bookingFee = $parseCurrency($row[21]);
                $salesTax = $parseCurrency($row[23]);
                $gross = $parseCurrency($row[8]);

                $data[] = compact('item', 'status', 'subTotal', 'excise', 'harbor', 'bookingFee', 'salesTax', 'gross', 'affiliate');

                $rowIndex++;
            }
            fclose($handle);

            // Initialize summaries
            $summary = [];
            $itemSummary = [];
            $totalSubtotal = $totalExcise = $totalHarbor = $totalBookingFee = $totalSalesTax = $totalGross = 0;

            // Aggregate values
            foreach ($data as $row) {
                $status = $row['status'];
                $item = $row['item'];

                if (!isset($summary[$status])) {
                    $summary[$status] = [
                        '_items' => [],
                        '_subtotal' => 0,
                        '_excise' => 0,
                        '_harbor' => 0,
                        '_bookingFee' => 0,
                        '_salesTax' => 0,
                        '_gross' => 0,
                    ];
                }
                if (!isset($summary[$status]['_items'][$item])) {
                    $summary[$status]['_items'][$item] = [
                        'subtotal' => 0,
                        'excise' => 0,
                        'harbor' => 0,
                        'bookingFee' => 0,
                        'salesTax' => 0,
                        'gross' => 0,
                    ];
                }
                // Sum per status/item
                $summary[$status]['_items'][$item]['subtotal'] += $row['subTotal'];
                $summary[$status]['_items'][$item]['excise'] += $row['excise'];
                $summary[$status]['_items'][$item]['harbor'] += $row['harbor'];
                $summary[$status]['_items'][$item]['bookingFee'] += $row['bookingFee'];
                $summary[$status]['_items'][$item]['salesTax'] += $row['salesTax'];
                $summary[$status]['_items'][$item]['gross'] += $row['gross'];

                // Sum per status totals
                $summary[$status]['_subtotal'] += $row['subTotal'];
                $summary[$status]['_excise'] += $row['excise'];
                $summary[$status]['_harbor'] += $row['harbor'];
                $summary[$status]['_bookingFee'] += $row['bookingFee'];
                $summary[$status]['_salesTax'] += $row['salesTax'];
                $summary[$status]['_gross'] += $row['gross'];

                // Sum per item (all statuses)
                if (!isset($itemSummary[$item])) {
                    $itemSummary[$item] = [
                        'subtotal' => 0,
                        'excise' => 0,
                        'harbor' => 0,
                        'bookingFee' => 0,
                        'salesTax' => 0,
                        'gross' => 0,
                    ];
                }
                $itemSummary[$item]['subtotal'] += $row['subTotal'];
                $itemSummary[$item]['excise'] += $row['excise'];
                $itemSummary[$item]['harbor'] += $row['harbor'];
                $itemSummary[$item]['bookingFee'] += $row['bookingFee'];
                $itemSummary[$item]['salesTax'] += $row['salesTax'];
                $itemSummary[$item]['gross'] += $row['gross'];

                // Grand total sums
                $totalSubtotal += $row['subTotal'];
                $totalExcise += $row['excise'];
                $totalHarbor += $row['harbor'];
                $totalBookingFee += $row['bookingFee'];
                $totalSalesTax += $row['salesTax'];
                $totalGross += $row['gross'];
            }

          // Build header row
$header = [
    'Row Labels',
    'Sum of Subtotal Paid',
    $excise_column,
    $harbor_column,
];
if ($totalBookingFee) {
    $header[] = $bookingFee_column;
}
if ($totalSalesTax) {
    $header[] = $salesTax_column;
}
$header[] = 'Sum of Gross';

$rows = [$header];

// Build export rows (summary by status and item)
foreach ($summary as $status => $group) {
    // Status row
    $row = [
        $status,
        $group['_subtotal'],
        $group['_excise'],
        $group['_harbor']
    ];
    if ($totalBookingFee) {
        $row[] = $group['_bookingFee'];
    }
    if ($totalSalesTax) {
        $row[] = $group['_salesTax'];
    }
    $row[] = $group['_gross'];
    $rows[] = $row;
 
    // Item rows
    foreach ($group['_items'] as $item => $values) {
        $itemRow = [
            $item,
            $values['subtotal'],
            $values['excise'],
            $values['harbor'],
        ];
        if ($totalBookingFee) {
            $itemRow[] = $values['bookingFee'];
        }
        if ($totalSalesTax) {
            $itemRow[] = $values['salesTax'];
        }
        $itemRow[] = $values['gross'];
        if($values['gross'] > 0) {
            $rows[] = $itemRow;
        }
        
    }
    //dd($rows);
}

// Grand total
$grandTotalRow = [
    'Grand Total',
    $totalSubtotal,
    $totalExcise,
    $totalHarbor,
];
if ($totalBookingFee) {
    $grandTotalRow[] = $totalBookingFee;
}
if ($totalSalesTax) {
    $grandTotalRow[] = $totalSalesTax;
}
$grandTotalRow[] = $totalGross;
$rows[] = $grandTotalRow;

            // Build export rows (summary by status and item)
            // bfore saving, add a blank row for better readability 09 AUg
//             $rows = [[
// 'Row Labels',
// 'Sum of Subtotal Paid',
// $excise_column,
// $harbor_column,
// $bookingFee_column,
// $totalSalesTax? $salesTax_column:null,
// 'Sum of Gross'
// ]];


// $isFirst = true;
// foreach ($summary as $status => $group) {



// $rows[] = [
// $status,
// $group['_subtotal'],
// $group['_excise'],
// $group['_harbor'],
// $group['_bookingFee'],
// $totalSalesTax ?$group['_salesTax'] :null,
// $group['_gross'],
// ];


// foreach ($group['_items'] as $item => $values) {
// $rows[] = [

// $item,
// $values['subtotal'],
// $values['excise'],
// $values['harbor'],
// $values['bookingFee'],
// $totalSalesTax ? $values['salesTax']:null,
// $values['gross'],
// ];
// }
// $isFirst = false;


// }

 
// $rows[] = [
// 'Grand Total',
// $totalSubtotal,
// $totalExcise,
// $totalHarbor,
// $totalBookingFee,
// $totalSalesTax ? $totalSalesTax :null,
// $totalGross,
// ];
// bfore saving, add a blank row for better readability 09 AUg
            // Additional metadata rows
            $rows[] = ['', '', '', '', '', ''];
            $rows[] = ['', '', '', '', '', ''];
            $rows[] = ['', '', '', '', '', ''];
            $rows[] = ['Customer', $reports->customer_id];
            $rows[] = ['Invoice Number', $reports->invoice_number];
            $rows[] = ['Due Date', Carbon::parse($posting_date)->format('m/d/Y')];

            $location = Location::findOrFail($reports->location_id);
            $rows[] = ['', '', '', '', '', '']; // blank row

            // Build Sage invoice second block rows
            $rows[] = ["Entry into Sage as Invoice", '', '', '', "Department : $location->name"];
            $rows[] = [' ', 'GL Account', 'Amount', 'Memo', "Location : $location->location_code"];

            // Prepare Excel rows for Sage invoice report
            $rows_excel2 = [[
                'DONOTIMPORT', 'POSTING_DATE', 'DESCRIPTION', 'INVOICE_NO', 'CUSTOMER_ID',
                'TOTAL_DUE', 'ACCT_NO', 'AMOUNT', 'CREATED_DATE', 'DUE_DATE',
                'LINE_NO', 'BATCH_TITLE', 'PO_NO', 'MEMO', 'LOCATION_ID', 'DEPT_ID', 'ARINVOICEITEM_CLASSID'
            ]];

            // Calculate GL totals based on $data grouping by GL code (with affiliate override)
            $glTotals = [];
            foreach ($data as $entry) {
                $itemName = $entry['item'];
                if(isset($glCodes[$itemName]) || (isset($glCodes_sub[$itemName]))){
                    if($itemName == 'Capt Choice Dolphin SS') {
                        $glCode = $glCodes[$itemName] ?? $glCodes_sub[$itemName] ?? null;
                        //dd($glCode,$itemName);
                    }

                    $glCode = $glCodes[$itemName] ?? $glCodes_sub[$itemName] ?? null;
                }else{                       
                    throw new \RuntimeException(
                        "Item missing: |$itemName is not available in Consolidated Data."
                    );
                    //throw new \RuntimeException("Item missing: $itemName");
                }

                $affiliateKey = $entry['affiliate'] ?? null;
                if ($affiliateKey && isset($affiliates[$affiliateKey]) && !empty($affiliates[$affiliateKey]['glcode'])) {
                    $glCode = $affiliates[$affiliateKey]['glcode'];
                }

                if ($glCode !== null) {
                    if (!isset($glTotals[$glCode])) {
                        $glTotals[$glCode] = 0;
                    }
                    $glTotals[$glCode] += $entry['subTotal']; // Use subTotal as in original code
                }
            }

            // Gather recurring sums from summary for recognized and previously collected statuses
            $recognizedCollected = $summary['Recognized revenue: collected'] ?? [
                '_gross' => 0,
                '_bookingFee' => 0,
                '_excise' => 0,
                '_harbor' => 0,
                '_salesTax' => 0,
            ];
            $recognizedPreviouslyCollected = $summary['Recognized revenue: previously collected'] ?? [
                '_gross' => 0,
                '_bookingFee' => 0,
                '_excise' => 0,
                '_harbor' => 0,
                '_salesTax' => 0,
            ];

            $recognizedBookingSum = $recognizedCollected['_bookingFee'] ?? 0;
            $previousBookingSum = $recognizedPreviouslyCollected['_bookingFee'] ?? 0;
            $deferredSum = $recognizedCollected['_gross'] ?? 0;
            $prevCollectedSum = $recognizedPreviouslyCollected['_gross'] ?? 0;

            $index = 1;
            $index_new = 1;
            $glTotal = 0;

            //dd($glTotals);
            // Loop gl totals and build Sage rows
            foreach ($glTotals as $gl => $subtotal) {
                $locationCode = $codes[$gl]['location_code'] ?? null;
                $departmentCode = $codes[$gl]['department_code'] ?? null;

                // The original formula for amount per GL code:
                // prev_collected - (recognized booking + previous booking) + deferred_sum
                $amount = $prevCollectedSum - ($recognizedBookingSum + $previousBookingSum) + $deferredSum;
  if($index==1){
                        $cls = 'Class : Public';
                    }else{
                        $cls = '';
                    }
                $rows[] = [
                    $index++,
                    $gl,
                    $subtotal,
                    'Boat Trip Revenue',
                     $cls,
                ];
        
                $rows_excel2[] = [
                    '',
                    Carbon::parse($posting_date)->format('m/d/Y'),
                    'FH Daily Revenue Posting - Credit Card Deposit',
                    $reports->invoice_number,
                    $reports->customer_id,
                    '',
                    $gl,
                    $subtotal,
                    Carbon::parse($posting_date)->format('m/d/Y'),
                    Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                    $index_new++,
                    '',
                    '',
                    '',
                    $locationCode,
                    $location->department,
                    '',
                ];

                // Accumulate grand total on just subtotal for now (you can adjust if needed)
                $glTotal += $subtotal;
            }

            // Additional rows for other GL accounts - you can refactor for readability
            // I've fixed variable name typos and consistently used variables instead of literals

            // Deferred revenue advancement (2302)
            $deferredCollected = $summary['Deferred revenue: collected']['_gross'] ?? 0;
            $prevCollectedSum = $recognizedPreviouslyCollected['_gross'] ?? 0;
            $deferredAmount = $deferredCollected - $prevCollectedSum;

            $rows[] = [
                $index++,
                '2302',
                $deferredAmount,
                'Advance deposits (2302)',
            ];
            $rows_excel2[] = [
                '',
                Carbon::parse($posting_date)->format('m/d/Y'),
                'FH Daily Revenue Posting - Credit Card Deposit',
                $reports->invoice_number,
                $reports->customer_id,
                '',
                '2302',
                $deferredAmount,
                Carbon::parse($posting_date)->format('m/d/Y'),
                Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                $index_new++,
                '',
                '',
                '',
                $locationCode,
                // $codes['2302']['location_code'] ?? null,
                '',
                // $codes['2302']['department_code'] ?? null,
                '',
            ];
            $glTotal += $deferredAmount;

            // Credit card fees (5002)
            $rows[] = [
                $index++,
                '5002',
                $net_fee,
                'Credit Card Fees',
            ];
            $rows_excel2[] = [
                '',
                Carbon::parse($posting_date)->format('m/d/Y'),
                'FH Daily Revenue Posting - Credit Card Deposit',
                $reports->invoice_number,
                $reports->customer_id,
                '',
                '5002',
                $net_fee,
                Carbon::parse($posting_date)->format('m/d/Y'),
                Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                $index_new++,
                '',
                '',
                '',
                $locationCode,
                // $codes['5002']['location_code'] ?? null,
                $location->department,
                // $codes['5002']['department_code'] ?? null,
                '',
            ];
            $glTotal += $net_fee;

            // Similar handling for other tax accounts, similar to original logic, fix naming:

            // Recognized revenue and prior (excise and sales tax) for GL 6009
            $recognizedSum = $recognizedCollected['_excise'] ?? 0;
            $prevExciseSum = $recognizedPreviouslyCollected['_excise'] ?? 0;
            $recognizedSalesSum = $recognizedCollected['_salesTax'] ?? 0;
            $prevExciseSalesSum = $recognizedPreviouslyCollected['_salesTax'] ?? 0;
            $total_get = -$recognizedSum - $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum;    
            $rows[] = [
                $index++,
                '6009',
                $total_get?$total_get:"0.00",
                'GET',
            ];
            $rows_excel2[] = [
                '',
                Carbon::parse($posting_date)->format('m/d/Y'),
                'FH Daily Revenue Posting - Credit Card Deposit',
                $reports->invoice_number,
                $reports->customer_id,
                '',
                '6009',
                -$recognizedSum - $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum,
                Carbon::parse($posting_date)->format('m/d/Y'),
                Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                $index_new++,
                '',
                '',
                '',
                $locationCode,
                // $codes['6009']['location_code'] ?? null,
                $location->department,
                // $codes['6009']['department_code'] ?? null,
                '',
            ];
            $glTotal += (-$recognizedSum - $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum);

            // Harbor tax GL 6029
            $recognizedHarborSum = $recognizedCollected['_harbor'] ?? 0;
            $prevHarborSum = $recognizedPreviouslyCollected['_harbor'] ?? 0;
            $total_habor_tax = -$recognizedHarborSum - $prevHarborSum;

            $rows[] = [
                $index++,
                '6029',
               $total_habor_tax?$total_habor_tax:"0.00",
                'Harbor Tax',
            ];
            $rows_excel2[] = [
                '',
                Carbon::parse($posting_date)->format('m/d/Y'),
                'FH Daily Revenue Posting - Credit Card Deposit',
                $reports->invoice_number,
                $reports->customer_id,
                '',
                '6029',
                -$recognizedHarborSum - $prevHarborSum,
                Carbon::parse($posting_date)->format('m/d/Y'),
                Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                $index_new++,
                '',
                '',
                '',
                $locationCode,
                // $codes['6029']['location_code'] ?? null,
                $location->department,
                // $codes['6029']['department_code'] ?? null,
                '',
            ];
            $glTotal += (-$recognizedHarborSum - $prevHarborSum);

            // Taxes payable GL 2303 (sum of harbor + excise and sales tax)
            $total_tax_payable = ($prevHarborSum + $recognizedHarborSum) +
                    ($recognizedSum + $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum);
            $rows[] = [
                $index++,
                '2303',
                
                    $total_tax_payable?$total_tax_payable:"0.00"
                    ,
                'Taxes Payable',
            ];
            $rows_excel2[] = [
                '',
                Carbon::parse($posting_date)->format('m/d/Y'),
                'FH Daily Revenue Posting - Credit Card Deposit',
                $reports->invoice_number,
                $reports->customer_id,
                '',
                '2303',
                
                    ($prevHarborSum + $recognizedHarborSum) +
                    ($recognizedSum + $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum)
                    ,
                Carbon::parse($posting_date)->format('m/d/Y'),
                Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                $index_new++,
                '',
                '',
                '',
                $locationCode,
                // $codes['2303']['location_code'] ?? null,
                '',
                // $codes['2303']['department_code'] ?? null,
                '',
            ];
            $glTotal += (($prevHarborSum + $recognizedHarborSum) + ($recognizedSum + $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum));

            if ($location_id==2 || $location_id==6) {
            // Booking fee GL 4000
            $total_booking_fee = $recognizedBookingSum + $previousBookingSum;
            $rows[] = [
                $index++,
                '4000',
                $total_booking_fee?$total_booking_fee:"0.00",
                'Booking fee',
            ];
        }
            $rows_excel2[] = [
                '',
                Carbon::parse($posting_date)->format('m/d/Y'),
                'FH Daily Revenue Posting - Credit Card Deposit',
                $reports->invoice_number,
                $reports->customer_id,
                '',
                '4000',
                $recognizedBookingSum + $previousBookingSum,
                Carbon::parse($posting_date)->format('m/d/Y'),
                Carbon::parse($posting_date)->addDays(2)->format('m/d/Y'),
                $index_new++,
                '',
                '',
                '',
                $locationCode,
                // $codes['4000']['location_code'] ?? null,
                $location->department,
                // $codes['4000']['department_code'] ?? null,
                '',
            ];
            $glTotal += ($recognizedBookingSum + $previousBookingSum);

            // Grand total
            $rows[] = [
                'TOTAL',
                '',
                '$' . number_format(
                    $prevCollectedSum
                    - ($recognizedBookingSum + $previousBookingSum)
                    + $deferredSum
                    + $deferredAmount
                    - $recognizedSum - $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum
                    - $recognizedHarborSum - $prevHarborSum
                    + ($prevHarborSum + $recognizedHarborSum) + ($recognizedSum + $prevExciseSum - $recognizedSalesSum - $prevExciseSalesSum)
                    + ($recognizedBookingSum + $previousBookingSum)
                    + $net_fee,
                    2
                ),
            ];

            // --- Build raw CSV rows sheet for export (2nd Excel sheet)
            $rawCSVRows = [];
            $header = null;
            if (($handle = fopen($file, 'r')) !== false) {
                while (($row = fgetcsv($handle, 5000, ',')) !== false) {
                    if (empty(array_filter($row))) continue;

                    if (!$header) {
                        $header = $row;
                        $combined[] = array_combine($header, $header);
                        continue;
                    }

                    if (count($row) === count($header)) {
                        $combined[] = array_combine($header, $row);
                    }
                    
                }
            //    8 Aug for refucnd correct 
                // $cleanedRows = [];

                // foreach ($combined as $row) {
                //     foreach ($row as $key => $value) {
                //         // Remove $ and commas, and convert to float **only if numeric**
                //         if (is_string($value) && preg_match('/^\$?-?[\d,]+\.\d{2}$/', $value)) {
                //             $row[$key] = floatval(str_replace([',', '$'], '', $value));
                //             // $row[$key] = $value;
                //         }
                //     }
                //     $cleanedRows[] = $row;
                // }

                // above for refun corect
                $cleanedRows = [];
 
foreach ($combined as $row) {
    foreach ($row as $key => $value) {
        // Step 1: Remove unwanted characters
        if (is_string($value)) {
            // Remove $, #, *, and spaces. Keep - ONLY if it's part of a negative number.
            $value = str_replace(['$', ',', '*'], '', $value);
            // $value = str_replace(['$', ',', '#', '*', ' '], '', $value);
            // Remove - if it's not leading (e.g., "1-234" -> "1234", "-1234" kept as "-1234")
            // if (substr($value, 0, 1) !== '-') {
            //     $value = str_replace('-', '', $value);
            // }
        }

        // Step 2: Convert to float if it still looks like a number
        if (is_numeric($value)) {
            if($value==0.0){
            $row[$key] = "$0.00";
            }else{
            $row[$key] = floatval($value);
            }
            
        } else {
            // Optionally, set to null or leave as is:
            $row[$key] = $value === '' ? null : $value;
        }
    }
    $cleanedRows[] = $row;
}
 

                $rawCSVRows[] = $cleanedRows;

                 if (isset($rawCSVRows[0]) && is_array($rawCSVRows[0])) {
                    $rawCSVRows = $rawCSVRows[0]; // Flatten it
                }
                
                // Check structure

                //dd($rawCSVRows);
            
                fclose($handle);
            }

            $sheets = [];
            // Main grouped summary sheet
            $sheets[] = new GroupedSummarySheet($rows);


            // Raw CSV data sheet
            $sheets[] = new RawSalesSheet($rawCSVRows, $location->name);

            /*$sheets[] = new class($rawCSVRows, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, 
            \Maatwebsite\Excel\Concerns\WithTitle,
            \Maatwebsite\Excel\Concerns\WithColumnFormatting {

                private $rows;
                private $locationName;

                public function __construct($rows, $locationName)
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
                        'B' => NumberFormat::FORMAT_CURRENCY_USD,
                        'C' => NumberFormat::FORMAT_CURRENCY_USD, // "$1,234.56"
                        'D' => NumberFormat::FORMAT_CURRENCY_USD,
                        'E' => NumberFormat::FORMAT_CURRENCY_USD,
                        'F' => NumberFormat::FORMAT_CURRENCY_USD,
                        'G' => NumberFormat::FORMAT_CURRENCY_USD,
                        'H' => NumberFormat::FORMAT_CURRENCY_USD,

                    ];
                }
            };*/

            // Optional payout refunds and rows sheet (3rd sheet)
            if (!empty($payoutRows) || !empty($payoutRefunds)) {
                $sheets[] = new class($payoutRefunds, $payoutRows, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle {
                    private $payoutRefunds;
                    private $payoutRows;
                    private $locationName;

                    public function __construct(array $payoutRefunds, array $payoutRows, string $locationName)
                    {
                        $this->payoutRefunds = $payoutRefunds;
                        $this->payoutRows = $payoutRows;
                        $this->locationName = $locationName;
                    }
                    public function array(): array
                    {
                        return array_merge(
                            $this->payoutRefunds,
                            [[''], ['']], // Two empty rows
                            $this->payoutRows
                        );
                    }
                    public function title(): string
                    {
                        return 'Refunds';
                    }
                };
            }

            // Save first Excel file (summary)
            $filename = Carbon::parse($posting_date)->format('m.d.y') . '.Daily Revenue Entries.'.$location->location_code . time() . '.xlsx';
            $path = "reports/output/{$filename}";

            $reports->update([
                'pivot_group_report' => $filename,
            ]);

            Excel::store(new MultiSheetExport($sheets), $path, 'private');

            // Save second Excel file (Sage invoice)
            /*$sheets2 = [
                new class($rows_excel2, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle {
                    private $rows_excel2;
                    private $locationName;

                    public function __construct($rows_excel2, $locationName)
                    {
                        $this->rows_excel2 = $rows_excel2;
                        $this->locationName = $locationName;
                    }
                    public function array(): array
                    {
                        return $this->rows_excel2;
                    }
                    public function title(): string
                    {
                        return "Sage Invoice---" . $this->locationName . '-';
                    }
                }
            ];

            $filename2 = Carbon::parse($posting_date)->format('m.d.y') . '.Sage Invoice .'.$location->location_code . time() . '.xlsx';
            $path2 = "reports/sage/{$filename2}";

            Excel::store(new MultiSheetExport($sheets2), $path2, 'private');

            $reports->update([
                'sage_invoice_report' => $filename2,
            ]);*/

            $sheets2 = [
                new class($rows_excel2, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle {
                    private $rows_excel2;
                    private $locationName;
            
                    public function __construct($rows_excel2, $locationName)
                    {
                        $this->rows_excel2 = $rows_excel2;
                        $this->locationName = $locationName;
                    }
            
                    public function array(): array
                    {
                        return $this->rows_excel2;
                    }
            
                    public function title(): string
                    {
                        return "Sage Invoice---" . $this->locationName . '-';
                    }
                }
            ];
            
            $filename2 = Carbon::parse($posting_date)->format('m.d.y') . '.Sage Invoice.' . $location->location_code . time() . '.csv';
            $path2 = "reports/sage/{$filename2}";
            
            Excel::store(new MultiSheetExport($sheets2), $path2, 'private', \Maatwebsite\Excel\Excel::CSV);
            
            $reports->update([
                'sage_invoice_report' => $filename2,
            ]);
}

    // public function exportGroupedSummary($salesReportPath, $reports, $net_fee, $posting_date, $location_id, $payoutRefunds, $payoutRows, $combinedReportPath)
    // {
    //     //dd($combinedReportPath);
    //     if (Storage::disk('private')->exists($combinedReportPath )) {
    //         $file = Storage::disk('private')->path($combinedReportPath );
    //     } else {
    //         dd("not found");
    //     }
    //     //    'location_id',2 is belongs to the Ali Nui
    //     $glCodes = Item::get()->where('location_id', $location_id)->mapWithKeys(function ($item) {
    //         $key = trim($item->sub_name) ?: trim($item->name);
    //         return [$key => $item->gl_code];
    //     });

    //     $affiliates = AffiliateException::where('location_id', $location_id)
    //                 ->get()
    //                 ->mapWithKeys(function ($item) {
    //                     $key = $item->value;

    //                     return [
    //                         $key => [
    //                             'glcode' => $item->glcode,
    //                             'department' => $item->department,
    //                         ]
    //                     ];
    //                 });

    //     $codes = Item::where('location_id', $location_id)
    //             ->get()
    //             ->mapWithKeys(function ($item) {
    //                 $key = $item->gl_code;

    //                 return [
    //                     $key => [
    //                         'location_code' => $item->location_code,
    //                         'department_code' => $item->department_code,
    //                     ]
    //                 ];
    //             });

    //     if (!file_exists($file)) {
    //         return response()->json(['error' => 'File not found.'], 404);
    //     }

    //     $handle = fopen($file, 'r');

    //     $headers = fgetcsv($handle); // now this reads the first row as header
    //     $data = [];
    //     $rowIndex = 0;

    //     /*while (($row = fgetcsv($handle)) !== false) {
    //         if (count($row) === count($headers)) {
    //             $data[] = array_combine($headers, $row);
    //         }
    //     }*/

    //     while (($row = fgetcsv($handle)) !== false) {
    //         // Skip empty rows
    //         if (empty(array_filter($row))) continue;
        
    //         // Optional: skip header row (first row)
    //         if ($rowIndex === 0) {
    //             $rowIndex++;
    //             continue;
    //         }
    //         if (trim(strtolower($row[1] ?? '')) !== 'credit card') {
    //             continue;
    //         }
    //         $status = trim($row[3]);
    //         $item = trim(preg_replace('/\s*\[.*?\]/', '', $row[0]));

    //         $subTotal = floatval(preg_match('/^\((.*?)\)$/', $row[17], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row[17]));
    //         $excise = floatval(preg_match('/^\((.*?)\)$/', $row[18], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row[18]));
    //         $harbor = floatval(preg_match('/^\((.*?)\)$/', $row[19], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row[19]));
    //         $bookingFee = floatval(preg_match('/^\((.*?)\)$/', $row[21], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row[21]));
    //         $salesTax =  floatval(preg_match('/^\((.*?)\)$/', $row[23], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row[23]));
    //         $gross =  floatval(preg_match('/^\((.*?)\)$/', $row[8], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row[8]));
    //         $affiliate = trim($row[2]);

    //         $data[] = [
    //             'item' => $item,
    //             'status' => $status,
    //             'subTotal' => $subTotal,
    //             'excise' => $excise,
    //             'harbor' => $harbor,
    //             'bookingFee' => $bookingFee,
    //             'salesTax' => $salesTax,
    //             'gross' => $gross,
    //             'affiliate' => $affiliate,
    //         ];
    //         $rowIndex++;
    //     }
    //     fclose($handle);
    //     // array_pop($data); // remove total row if any

    //     $summary = [];
    //     $itemSummary = [];
    //     $totalSubtotal = 0;
    //     $totalExcise = 0;
    //     $totalHarbor = 0;
    //     $totalBookingFee = 0;
    //     $totalSalesTax = 0;
    //     $totalGross = 0;

    //     foreach ($data as $row) {
    //         $status = trim($row['status']);
    //         $item = trim(preg_replace('/\s*\[.*?\]/', '', $row['item']));

    //         $subTotal = floatval(preg_match('/^\((.*?)\)$/', $row['subTotal'], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row['subTotal']));
    //         $excise = floatval(preg_match('/^\((.*?)\)$/', $row['excise'], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row['excise']));
    //         $harbor = floatval(preg_match('/^\((.*?)\)$/', $row['harbor'], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row['harbor']));
    //         $bookingFee = floatval(preg_match('/^\((.*?)\)$/', $row['bookingFee'], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row['bookingFee']));
    //         $salesTax =  floatval(preg_match('/^\((.*?)\)$/', $row['salesTax'], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row['salesTax']));
    //         $gross =  floatval(preg_match('/^\((.*?)\)$/', $row['gross'], $m) ? '-' . str_replace(['$', ',', ' '], '', $m[1]) : str_replace(['$', ',', ' '], '', $row['gross']));
    //         $affiliate = trim($row['affiliate']);
    //         // Group by status
    //         if (!isset($summary[$status])) {
    //             $summary[$status] = [
    //                 '_items' => [],
    //                 '_subtotal' => 0,
    //                 '_excise' => 0,
    //                 '_harbor' => 0,
    //                 '_bookingFee' => 0,
    //                 '_salesTax' => 0,
    //                 '_gross' => 0,
    //             ];
    //         }

    //         if (!isset($summary[$status]['_items'][$item])) {
    //             $summary[$status]['_items'][$item] = ['subtotal' => 0, 'excise' => 0, 'harbor' => 0, 'bookingFee' => 0, 'salesTax' => 0, 'gross' => 0];
    //         }

    //         $summary[$status]['_items'][$item]['subtotal'] += $subTotal;
    //         $summary[$status]['_items'][$item]['excise'] += $excise;
    //         $summary[$status]['_items'][$item]['harbor'] += $harbor;
    //         $summary[$status]['_items'][$item]['bookingFee'] += $bookingFee;
    //         $summary[$status]['_items'][$item]['salesTax'] += $salesTax;
    //         $summary[$status]['_items'][$item]['gross'] += $gross;
    //         $summary[$status]['_subtotal'] += $subTotal;
    //         $summary[$status]['_excise'] += $excise;
    //         $summary[$status]['_harbor'] += $harbor;
    //         $summary[$status]['_bookingFee'] += $bookingFee;
    //         $summary[$status]['_salesTax'] += $salesTax;
    //         $summary[$status]['_gross'] += $gross;
    //         // Group by item for second block
    //         if (!isset($itemSummary[$item])) {
    //             $itemSummary[$item] = [
    //                 'subtotal' => 0,
    //                 'excise' => 0,
    //                 'harbor' => 0,
    //                 'bookingFee' => 0,
    //                 'salesTax' => 0,
    //                 'gross' => 0,
    //             ];
    //         }
    //         $itemSummary[$item]['subtotal'] += $subTotal;
    //         $itemSummary[$item]['excise'] += $excise;
    //         $itemSummary[$item]['harbor'] += $harbor;
    //         $itemSummary[$item]['bookingFee'] += $bookingFee;
    //         $itemSummary[$item]['salesTax'] += $salesTax;
    //         $itemSummary[$item]['gross'] += $gross;

    //         $totalSubtotal += $subTotal;
    //         $totalExcise += $excise;
    //         $totalHarbor += $harbor;
    //         $totalBookingFee += $bookingFee;
    //         $totalSalesTax += $salesTax;
    //         $totalGross += $gross;
    //     }

    //     // Create rows for export
    //     $rows = [['Accrual status', 'Item', 'Sum of Subtotal Paid', 'Sum of HI State Excise Tax (4.712%) Paid', 'Sum of Harbor Tax (3%) Paid', 'Sum of Booking Fee (6%) Paid', 'Sum of Sales Tax 2023 (4.167%) Paid', 'Sum of Gross']];
    //     $isFirst = true;
    //     foreach ($summary as $status => $group) {

    //         foreach ($group['_items'] as $item => $values) {
    //             $rows[] = [
    //                 $isFirst ? '  '  : '', // only show in first row

    //                 '  ' . $item,
    //                 '$' . $values['subtotal'],
    //                 '$' . $values['excise'],
    //                 '$' . $values['harbor'],
    //                 '$' . $values['bookingFee'],
    //                 '$' . $values['salesTax'],
    //                 '$' . $values['gross'],
    //             ];
    //         }
    //         $isFirst = false; // only first row will show $item

    //         $rows[] = [
    //             $status,
    //             '',
    //             '$' . $group['_subtotal'],
    //             '$' . $group['_excise'],
    //             '$' . $group['_harbor'],
    //             '$' . $group['_bookingFee'],
    //             '$' . $group['_salesTax'],
    //             '$' . $group['_gross'],
    //         ];
    //     }

    //     // Grand total
    //     $rows[] = [
    //         'Grand Total',
    //         ' ',
    //         '$' . $totalSubtotal,
    //         '$' . $totalExcise,
    //         '$' . $totalHarbor,
    //         '$' . $totalBookingFee,
    //         '$' . $totalSalesTax,
    //         '$' . $totalGross,
    //     ];

    //     $rows[] = ['', '', '', '', '', ''];
    //     $rows[] = ['', '', '', '', '', ''];
    //     $rows[] = ['', '', '', '', '', ''];

    //     $rows[] = ['Customer', $reports->customer_id ];
    //     $rows[] = ['Invoice Number', $reports->invoice_number];
    //     $rows[] = ['Due Date', Carbon::parse($posting_date)->format('m.d.y')];


    //    $location = Location::findOrFail($reports->location_id);


    //     // Leave 2 blank rows
    //     $rows[] = ['', '', '', '', '', ''];
      
    //     // Add second block grouped by Item
    //     $rows[] = ["Entry into Sage as Invoice", '', '', '', "Department : $location->name"];
    //     $rows[] = [' ', 'GL Account', 'Amount','Memo','Location : 3090'];

    //     $rows_excel2 = [['DONOTIMPORT', 'POSTING_DATE', 'DESCRIPTION', 'INVOICE_NO', 'CUSTOMER_ID', 'TOTAL_DUE', 'ACCT_NO', 'AMOUNT', 'CREATED_DATE', 'DUE_DATE', 'LINE_NO', 'BATCH_TITLE', 'PO_NO', 'MEMO', 'LOCATION_ID', 'DEPT_ID', 'ARINVOICEITEM_CLASSID']];

    //     // Group subtotals by GL Code
    //     $glTotal = 0;

    //     $glTotals = [];
    //     foreach ($data as $itemName => $details) {
    //         $glCode = $glCodes[$itemName] ?? null;
    //         $affiliateKey = $details['affiliate'] ?? null;

    //         if ($affiliateKey && isset($affiliates[$affiliateKey])) {
    //             $affiliateData = $affiliates[$affiliateKey];
    //             if($affiliateData['glcode'] != '')
    //                 $glCode = $affiliateData['glcode'];
    //         }
    //         if ($glCode !== null) {
    //             if (!isset($glTotals[$glCode])) {
    //                 $glTotals[$glCode] = 0;
    //             }
    //             $glTotals[$glCode] += $details['subTotal'];
    //             $glTotal += $details['subTotal'];
    //         }
    //     }

    //     /*foreach ($itemSummary as $itemName => $details) {
    //         // Default GL code from glCodes array
    //         $glCode = $glCodes[$itemName] ?? null;
        
    //         // Override GL code if an affiliate exception is present
    //         dd($affiliates,$itemName,$details);
    //         if (in_array($itemName, $affiliates[$itemName])) {
    //             $glCode = $affiliates[$itemName]['glcode']; // Use affiliate's GL code
    //             //$department = $affiliates[$itemName]['department']; // If needed
    //         }
        
    //         if ($glCode !== null) {
    //             if (!isset($glTotals[$glCode])) {
    //                 $glTotals[$glCode] = 0;
    //             }
        
    //             $glTotals[$glCode] += $details['subtotal'];
    //             $glTotal += $details['subtotal'];
    //         }
    //     }*/
        

    //     // Add rows with index
    //     $index = 1;
    //     $index_new = 1;
    //     $recognised_booking_sum = $summary['Recognized revenue: collected']['_bookingFee'] ?? 0;
    //     $prev_booking_sum       = $summary['Recognized revenue: previously collected']['_bookingFee'] ?? 0;

    //     foreach ($glTotals as $gl => $subtotal) {

    //         $deffered_sum = $summary['Recognized revenue: collected']['_gross'] ?? 0;
    //         $prev_collected_sum = $summary['Recognized revenue: previously collected']['_gross'] ?? 0;
    //         $locationCode = $codes[$gl]['location_code'] ?? null;
    //         $departmentCode = $codes[$gl]['department_code'] ?? null;

    //         $rows[] = [
    //             $index++,
    //             $gl,
    //             '$' . number_format(($prev_collected_sum - ($recognised_booking_sum + $prev_booking_sum) + $deffered_sum), 2),
    //             // '$' . number_format($subtotal,2),
    //             'Boat Trip Revenue',
    //             'Class : Public'

    //         ];

    //         $rows_excel2[] = [
    //             '',
    //             '',
    //             '',
    //             '',
    //             '',
    //             '',
    //             $gl,
    //             '$' . number_format(($prev_collected_sum - ($recognised_booking_sum + $prev_booking_sum) + $deffered_sum), 2),
    //             '',
    //             '',
    //             $index_new++,
    //             '',
    //             '',
    //             '',
    //             $locationCode,
    //             $departmentCode,
    //             '',

    //         ];
    //     }
    //     $prev_collected_sum = $summary['Recognized revenue: previously collected']['_gross'] ?? 0;
    //     $deffered_sum = $summary['Recognized revenue: collected']['_gross'] ?? 0;

    //     $first = $prev_collected_sum - ($recognised_booking_sum + $prev_booking_sum) + $deffered_sum;
    //     $deffered_sum = $summary['Deferred revenue: collected']['_gross'] ?? 0;
    //     $prev_collected_sum = $summary['Recognized revenue: previously collected']['_gross'] ?? 0;
    //     $rows[] = [
    //         $index++,
    //         '2302',
    //         '$' . number_format(($deffered_sum - $prev_collected_sum), 2),
    //         'Advance deposits (2302)'
    //     ];

    //     $locationCode = $codes['2302']['location_code'] ?? null;
    //     $departmentCode = $codes['2302']['department_code'] ?? null;
    //     $rows_excel2[] = [
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '2302',
    //         '$' . number_format(($deffered_sum - $prev_collected_sum), 2),
    //         '',
    //         '',
    //         $index_new++,
    //         '',
    //         '',
    //         '',
    //         $locationCode,
    //         $departmentCode,
    //         '',

    //     ];

    //     $glTotal += ($deffered_sum - $prev_collected_sum);
    //     $second = ($deffered_sum - $prev_collected_sum);

    //     $recognised_sum        = $summary['Recognized revenue: collected']['_excise'] ?? 0;
    //     $prev_excise_sum       = $summary['Recognized revenue: previously collected']['_excise'] ?? 0;
    //     $recognised_sales_sum  = $summary['Recognized revenue: collected']['_salesTax'] ?? 0;
    //     $prev_excise_sales_sum = $summary['Recognized revenue: previously collected']['_salesTax'] ?? 0;
    //     $rows[] = [
    //         $index++,
    //         '6009',
    //         '$' . number_format((-$recognised_sum - $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum), 2),
    //         'GET',
    //     ];

    //     $locationCode = $codes['6009']['location_code'] ?? null;
    //     $departmentCode = $codes['6009']['department_code'] ?? null;
    //     $rows_excel2[] = [
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '6009',
    //         '$' . number_format((-$recognised_sum - $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum), 2),
    //         '',
    //         '',
    //         $index_new++,
    //         '',
    //         '',
    //         '',
    //         $locationCode,
    //         $departmentCode,
    //         '',

    //     ];

    //     $glTotal += (-$recognised_sum - $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum);
    //     $third = (-$recognised_sum - $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum);

    //     $recognised__harbor_sum = $summary['Recognized revenue: collected']['_harbor'] ?? 0;
    //     $prev_harbor_sum       = $summary['Recognized revenue: previously collected']['_harbor'] ?? 0;

    //     $rows[] = [
    //         $index++,
    //         '6029',
    //         '$' . number_format((-$recognised__harbor_sum - $prev_harbor_sum ), 2) ,
    //         'Harbor Tax'
    //     ];

    //     $locationCode = $codes['6029']['location_code'] ?? null;
    //     $departmentCode = $codes['6029']['department_code'] ?? null;
    //     $rows_excel2[] = [
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '6029',
    //         '$' . number_format((-$recognised__harbor_sum - $prev_harbor_sum ), 2) ,
    //         '',
    //         '',
    //         $index_new++,
    //         '',
    //         '',
    //         '',
    //         $locationCode,
    //         $departmentCode,
    //         '',

    //     ];

    //     $glTotal += (-$recognised__harbor_sum - $prev_harbor_sum);
    //     $fourth  = (-$recognised__harbor_sum - $prev_harbor_sum);


    //     $rows[] = [
    //         $index++,
    //         '2303',
    //         '$' . number_format(($prev_harbor_sum + $recognised__harbor_sum) + ($recognised_sum + $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum), 2),
    //         'Taxes Payable',
    //     ];

    //     $locationCode = $codes['2303']['location_code'] ?? null;
    //     $departmentCode = $codes['2303']['department_code'] ?? null;
    //     $rows_excel2[] = [
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '2303',
    //         '$' . number_format(($prev_harbor_sum + $recognised__harbor_sum) + ($recognised_sum + $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum), 2),
    //         '',
    //         '',
    //         $index_new++,
    //         '',
    //         '',
    //         '',
    //         $locationCode,
    //         $departmentCode,
    //         '',

    //     ];
    //     $glTotal += (($prev_harbor_sum + $recognised__harbor_sum) + ($recognised_sum + $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum));
    //     $fifth = (($prev_harbor_sum + $recognised__harbor_sum) + ($recognised_sum + $prev_excise_sum - $recognised_sales_sum - $prev_excise_sales_sum));


    //     $recognised_booking_sum = $summary['Recognized revenue: collected']['_bookingFee'] ?? 0;
    //     $prev_booking_sum       = $summary['Recognized revenue: previously collected']['_bookingFee'] ?? 0;

    //     $locationCode = $codes['4000']['location_code'] ?? null;
    //     $departmentCode = $codes['4000']['department_code'] ?? null;
    //     $rows[] = [
    //         $index++,
    //         '4000',
    //         '$' . number_format(($recognised_booking_sum + $prev_booking_sum), 2),
    //         'Booking fee',
    //     ];

    //     $rows_excel2[] = [
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '4000',
    //         '$' . number_format(($recognised_booking_sum + $prev_booking_sum), 2),
    //         '',
    //         '',
    //         $index_new++,
    //         '',
    //         '',
    //         '',
    //         $locationCode,
    //         $departmentCode,
    //         '',

    //     ];
    //     $glTotal += ($recognised_booking_sum + $prev_booking_sum);
    //     $sixth = ($recognised_booking_sum + $prev_booking_sum);


    //     $rows[] = [
    //         $index++,
    //         '5002',
    //         '$' . number_format($net_fee, 2),
    //         'Credit Card Fees'
    //     ];

    //     $locationCode = $codes['5002']['location_code'] ?? null;
    //     $departmentCode = $codes['5002']['department_code'] ?? null;
    //     $rows_excel2[] = [
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '',
    //         '5002',
    //         '$' . number_format($net_fee, 2),
    //         '',
    //         '',
    //         $index_new++,
    //         '',
    //         '',
    //         '',
    //         $locationCode,
    //         $departmentCode,
    //         '',

    //     ];

    //     $glTotal += ($net_fee);
    //     $seven = ($net_fee);


    //     // Grand total
    //     $rows[] = [
    //         'TOTAL',
    //         '',
    //         // '$' . number_format($glTotal, 2),
    //         '$' . number_format(($first+$second+$third+$fourth+$fifth+$sixth+$seven), 2),
    //     ];
       


    //     // tofik sheikh
    //     $rawCSVRows = [];
    //     $header = null;

    //     if (!file_exists($file) || !is_readable($file)) {
    //         return $rawCSVRows;
    //     }

    //     if (!file_exists($file) || !is_readable($file)) {
    //         return $rawCSVRows;
    //     }
        
    //     if (($handle = fopen($file, 'r')) !== false) {
    //         while (($row = fgetcsv($handle, 5000, ',')) !== false) {
    //             // Skip empty lines
    //             if (empty(array_filter($row))) {
    //                 continue;
    //             }
        
    //             // First non-empty row is header
    //             if (!$header) {
    //                 $header = $row;
    //                 $rawCSVRows[] = array_combine($header, $header);
    //                 continue;
    //             }
        
    //             // Combine only if column count matches
    //             if (count($row) === count($header)) {
    //                 $rawCSVRows[] = array_combine($header, $row);
    //             }
    //         }
    //         fclose($handle);
    //     }        


    //     $sheets = [];

    //     $sheets[] = new GroupedSummarySheet($rows);

    //     // Sheet 2: Raw CSV Data
    //     $sheets[] = new class($rawCSVRows, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle {
    //         private $rows;
    //         private $locationName;

    //         public function __construct($rows, $locationName)
    //         {
    //             $this->rows = $rows;
    //             $this->locationName = $locationName;
    //         }
    //         public function array(): array
    //         {
    //             return $this->rows;
    //         }
    //         public function title(): string
    //         {
    //             return "Daily-Sales-by-Item---".$this->locationName.'-';
    //         }
    //     };

    //     //sheet 3

    //     if (!empty($payoutRows) || !empty($payoutRefunds)) {
    //         $sheets[] = new class($payoutRefunds, $payoutRows, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle {
    //             private $payoutRefunds;
    //             private $payoutRows;
    //             private $locationName;
        
    //             public function __construct(array $payoutRefunds, array $payoutRows, string $locationName)
    //             {
    //                 $this->payoutRefunds = $payoutRefunds;
    //                 $this->payoutRows = $payoutRows;
    //                 $this->locationName = $locationName;
    //             }
        
    //             public function array(): array
    //             {
    //                 return array_merge(
    //                     $this->payoutRefunds,
    //                     [[''], ['']], // Two empty rows
    //                     $this->payoutRows
    //                 );
    //             }
        
    //             public function title(): string
    //             {
    //                 return 'Payout Data - ' . substr($this->locationName, 0, 20);
    //             }
    //         };
    //     }
        
    //     // MM DD YY
    //     // Path within the private disk (no leading slash)
    //     $filename = Carbon::parse($posting_date)->format('m.d.y') . '.Daily Revenue Entries.3090' . time() . '.xlsx';
    //     $path = "reports/output/{$filename}";

    //     $reports->update([
    //         'pivot_group_report' => $filename,
    //     ]);

    //     // Save to the "private" disk
    //     //Excel::store($sheets, $path, 'private');

    //     Excel::store(new MultiSheetExport($sheets), $path, 'private');

    //     // Second Excel file

    //     $sheets2 = [
    //         new class($rows_excel2, $location->name) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle {
    //             private $rows_excel2;
    //             private $locationName;

    //             public function __construct($rows_excel2, $locationName)
    //             {
    //                 $this->rows_excel2 = $rows_excel2;
    //                 $this->locationName = $locationName;
    //             }
    //             public function array(): array
    //             {
    //                 return $this->rows_excel2;
    //             }
    //             public function title(): string
    //             {
    //                 return "Sage Invoice---".$this->locationName.'-';
    //             }
    //         }
    //     ];

        
    //     $filename = Carbon::parse($posting_date)->format('m.d.y') . '.Sage Invoice .3090' . time() . '.xlsx';
    //     $path2 = "reports/sage/{$filename}";
    //     Excel::store(new MultiSheetExport($sheets2), $path2, 'private');
    //       $reports->update([
    //         'sage_invoice_report' => $filename,
    //     ]);
    // }

    public function download($filename)
    {
        $path = "reports/sage/$filename";
        if (Storage::disk('private')->exists($path)) {
            return Storage::disk('private')->download($path);
        }

        abort(404);
    }


public function downloadFile(Request $request)
{
    $type = $request->input('type');
    $s = $request->input('fileName');
   
      $filePath = "reports/$type/$s";

    if (!Storage::exists($filePath)) {
        return response()->json([
            'success' => false,
            'message' => 'File not found.'
        ], 404);
    }

    return Storage::download($filePath); // Laravel will handle headers for binary files
}

// by MTS  01 Aug

public function checkCsvValidation($salesReportFile)
{
    // Ensure the file is provided
    if (!$salesReportFile) {
        return response()->json([
            'status' => 'error',
            'title' => '⚠️ File Missing',
            'message' => 'No file was uploaded.',
        ], 400);
    }

    // Get the original file name
    $filename = $salesReportFile->getClientOriginalName();

    // Open the file in read mode
    $handle = fopen($salesReportFile->getRealPath(), 'r');
    if (!$handle) {
        return response()->json([
            'status' => 'error',
            'title' => '⚠️ File Error',
            'filename' => $filename,
            'message' => 'Could not open the uploaded file.',
        ], 400);
    }

    // Read the first two rows of the file
    $sampleRows = [];
    for ($i = 0; $i < 2 && !feof($handle); $i++) {
        $sampleRows[] = fgets($handle);
    }

    fclose($handle);

    // Check if the file is comma-separated
    $isCommaSeparated = true;
    foreach ($sampleRows as $row) {
        if (substr_count($row, ',') < 1) {
            $isCommaSeparated = false;
            break;
        }
    }

    // Return error if not comma-separated
    if (!$isCommaSeparated) {
        return response()->json([
            'status' => 'error',
            'title' => '⚠️ Invalid CSV Format',
            'filename' => $filename,
            'message' => '
                <div style="line-height: 1.6; font-size: 14px;">
                    <p><b>🚫 File:</b> ' . $filename . '</p>
                    <p><b>Issue:</b> The uploaded CSV file is not using <code>commas</code> as field separators.</p>
                    <p>Please ensure your file is saved in <b>comma-separated</b> format (CSV using commas, not semicolons, tabs, space, or pipes).</p>
                    <p><b>Tip:</b> If you are exporting from Excel, choose "CSV (Comma delimited) (*.csv)" format.</p>
                </div>
            ',
        ], 422);
    }

    // Return null if validation passed
    return null;
}

public function checkCsvIndexValidation($salesReportFile)
{
    if (!$salesReportFile || !$salesReportFile->isValid()) {
        return response()->json([
            'status' => 'error',
            'title' => 'File Error',
            'message' => 'The uploaded file is invalid or missing.'
        ], 400);
    }

    $handle = fopen($salesReportFile->getRealPath(), 'r');

    if (!$handle) {
        return response()->json([
            'status' => 'error',
            'title' => 'Read Error',
            'message' => 'Unable to read the uploaded file.'
        ], 500);
    }

    // Skip the first row if it's extra information (optional)
    fgetcsv($handle); 

    // Read the actual header row
    $headers = fgetcsv($handle);

    fclose($handle);

    $expectedHeaders = [
        0  => "Item",
        1  => "Payment type",
        2  => "Affiliate",
        3  => "Accrual status",
        8  => "Gross",
        17 => "Subtotal Paid",
        18 => "HI State Excise Tax (4.712%) Paid",
        19 => "Harbor Tax (3%) Paid",
        21 => "Booking Fee (6%) Paid",
        23 => "Sales Tax 2023 (4.167%) Paid",
    ];

    $missingColumns = [];
    foreach ($expectedHeaders as $index => $expectedName) {
        $actualName = $headers[$index] ?? null;
        if (trim($actualName) !== $expectedName) {
            $missingColumns[] = "{$expectedName} (at Column Index: {$index})";
        }
    }

    if (!empty($missingColumns)) {
        $filename = $salesReportFile->getClientOriginalName();

        return response()->json([
            'status' => 'error',
            'title' => 'CSV Format Error!',
            'filename' => $filename,
            'message' => '
                <div style="line-height: 1.6; font-size: 14px;">
                    <p><b>🛑 Invalid CSV Structure Detected!</b></p>
                    <p><b>File Name:</b> ' . htmlspecialchars($filename) . '</p>
                    <p><b>Missing or incorrect columns:</b></p>
                    <ul style="margin-left: 16px; padding-left: 10px; list-style-type: disc;">' .
                        collect($missingColumns)->map(fn($c) => "<li>{$c}</li>")->implode('') .
                    '</ul>
                    <p>Please ensure your CSV file includes <b>all required columns</b> in the correct order and format.</p>
                </div>'
        ], 422);
    }

   
}

public function checkCsvValidationColumn($salesReportFile)
{
    // Ensure the file is provided
    if (!$salesReportFile) {
        return response()->json([
            'status' => 'error',
            'title' => '⚠️ File Missing',
            'message' => 'No file was uploaded.',
        ], 400);
    }
$filename = Storage::disk('private')->path($salesReportFile);
    // Get the original file name
 
    // Open the file in read mode
   $isCommaSeparatedForColumn = true;

if (($handles = fopen($filename, 'r')) !== false) {
    $rowIndex = 0;

    while (($row = fgets($handles)) !== false) {
        if ($rowIndex === 1) { // Read only the second row (index 1)
             $commaCount = substr_count($row, ',');
            
   
            if ($commaCount < 32) {
    $isCommaSeparatedForColumn = false;
    break;
}
        }
        $rowIndex++;
    }

    fclose($handles);
}  
 
  if ($isCommaSeparatedForColumn===false) {
        return response()->json([
            'status' => 'error',
            'title' => '⚠️ Invalid CSV Format',
            'filename' => $filename,
            'message' => '
                <div style="line-height: 1.6; font-size: 14px;">
                    <p><b>🚫 File:</b> missing columns </p>
                    <p><b>Issue:</b> Missing columns.</p>
                </div>
            ',
        ], 422);
    }

    // Return null if validation passed
    return null;
}

}
