<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    protected $table = 'stock_ins';
    protected $primaryKey = 'stock_in_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'stock_in_id',
        'item_id',
        'quantity_added',
        'stock_in_date',
        'supplier_id',
        'recorded_by'
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'item_id', 'item_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }
}
