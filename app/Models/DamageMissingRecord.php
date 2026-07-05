<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageMissingRecord extends Model
{
    protected $table = 'damage_missing_records';
    protected $primaryKey = 'damage_report_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'damage_report_id',
        'item_id',
        'item_name',
        'report_type',
        'quantity',
        'report_notes',
        'attachment_file',
        'reported_by',
        'report_date'
    ];

    public function inventory()
    {
        return $this->belongsTo(
            Inventory::class,
            'item_id',
            'item_id'
        );
    }
}