<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    protected $table = 'stock_outs';
    protected $primaryKey = 'stock_out_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'stock_out_id',
        'item_id',
        'quantity_used',
        'stock_out_date',
        'homestay_unit_id',
        'recorded_by'
    ];

    public function inventory()
    {
        return $this->belongsTo(
            Inventory::class,
            'item_id',
            'item_id'
        );
    }

    public function homestay()
    {
        return $this->belongsTo(
            HomestayUnit::class,
            'homestay_unit_id',
            'homestay_unit_id'
        );
    }
}