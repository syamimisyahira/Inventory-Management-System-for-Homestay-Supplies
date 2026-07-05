<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomestayUnit extends Model
{
    protected $table = 'homestay_units';
    protected $primaryKey = 'homestay_unit_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'homestay_unit_id',
        'unit_name',
        'unit_location',
        'unit_status',
        'created_date'
    ];
}
