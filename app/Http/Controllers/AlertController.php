<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Inventory::whereColumn(
            'quantity',
            '<=',
            'minimum_quantity'
        )->get();

        return view('admin.alerts', compact('alerts'));
    }
}