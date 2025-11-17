<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
        use HasFactory;

         protected $fillable = [
        'location_id', 'code', 'name', 'sub_name', 'sku',
        'ledger', 'dashboard', 'gl_code', 'location_code',
        'DEPARTMENT_code', 'kpis', 'status'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
