<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'purchases';
    protected $primaryKey = 'purchase_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'purchase_id',
        'supplier_id',
        'supplier_name',
        'item_id',
        'item_name',
        'quantity_purchased',
        'purchase_cost',
        'purchase_date',
        'receipt_file'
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
