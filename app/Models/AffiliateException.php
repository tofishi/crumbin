<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateException extends Model
{
    use HasFactory;

    protected $table = 'affiliate_exceptions';

    protected $fillable = [
        'key',
        'value',
        'glcode',
        'department',
        'location_id',
        'location',
        'status',
    ];
}
