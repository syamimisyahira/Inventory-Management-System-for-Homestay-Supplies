<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventories';
    protected $primaryKey = 'item_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'item_id',
        'item_name',
        'category',
        'quantity',
        'minimum_quantity',
        'item_description',
        'created_date'
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'item_id', 'item_id');
    }
}

