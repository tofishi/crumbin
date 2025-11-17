<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
    'location_id',
    'posting_date',
    'payout_id',
    'customer_id',
    'invoice_number',
    'net_fee',
    'sales_report',
    'refund_report',
    'payout_report',
    'pivot_group_report',
    'sage_invoice_report',
    'status',
    'created_at',
    'updated_at',
];

}
