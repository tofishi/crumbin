<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    //
        use HasFactory;

    protected $fillable = ['name', 'location_code','department','status'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }

}
