<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportsLog extends Model
{
    protected $table = 'reports_log';

    protected $fillable = [
        'sales_file_name',
        'payout_file_name',
        'refund_files_name',
        'output_file_name',
    ];
}
