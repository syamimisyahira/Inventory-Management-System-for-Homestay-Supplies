<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\DamageMissingRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $totalInventory = Inventory::count();

        $totalStockIn = StockIn::whereBetween('stock_in_date', [$startOfWeek, $endOfWeek])->count();
        $totalStockOut = StockOut::whereBetween('stock_out_date',[$startOfWeek, $endOfWeek])->count();

        $lowStockCount = Inventory::whereColumn(
            'quantity',
            '<=',
            'minimum_quantity'
        )->count();

        $stockIns = StockIn::with('inventory')
            ->whereBetween('stock_in_date', [$startOfWeek, $endOfWeek])
            ->latest('stock_in_date')
            ->take(3)
            ->get();
            
        $stockOuts = StockOut::with(['inventory','homestay'])
            ->whereBetween('stock_out_date', [$startOfWeek, $endOfWeek])
            ->latest('stock_out_date')
            ->take(3)
            ->get();

        $damages = DamageMissingRecord::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->latest()
            ->take(3)
            ->get();

        $inventoryChart = StockIn::join('suppliers', 'stock_ins.supplier_id', '=', 'suppliers.supplier_id')
            ->select('suppliers.supplier_name', DB::raw('count(*) as total'))
            ->whereMonth('stock_ins.stock_in_date', Carbon::now()->month)
            ->groupBy('suppliers.supplier_name')
            ->get();

        $stockOutChart = StockOut::join('homestay_units', 'stock_outs.homestay_unit_id', '=', 'homestay_units.homestay_unit_id')
            ->select('homestay_units.unit_name', DB::raw('count(*) as total'))
            ->whereMonth('stock_outs.stock_out_date', Carbon::now()->month)
            ->groupBy('homestay_units.unit_name')
            ->get();

        $damageChart = DamageMissingRecord::select('report_type', DB::raw('count(*) as total'))
            ->whereMonth('created_at', Carbon::now()->month)
            ->groupBy('report_type')
            ->get();
        
        return view('admin.dashboard', compact(
            'totalInventory',
            'totalStockIn',
            'totalStockOut',
            'lowStockCount',
            'stockIns',
            'stockOuts',
            'damages',
            'inventoryChart',
            'stockOutChart',
            'damageChart'
        ));

    }

    public function staffDashboard()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $totalInventory = Inventory::count();
        $totalStockIn = StockIn::whereBetween('stock_in_date', [$startOfWeek, $endOfWeek])->count();
        $totalStockOut = StockOut::whereBetween('stock_out_date', [$startOfWeek, $endOfWeek])->count();

        $lowStockCount = Inventory::whereColumn(
            'quantity',
            '<=',
            'minimum_quantity'
        )->count();

        $stockIns = StockIn::with('inventory')
            ->whereBetween('stock_in_date', [$startOfWeek, $endOfWeek])
            ->latest('stock_in_date')
            ->take(3)
            ->get();
        
        $stockOuts = StockOut::with(['inventory','homestay'])
            ->whereBetween('stock_out_date', [$startOfWeek, $endOfWeek])
            ->latest('stock_out_date')
            ->take(3)
            ->get();

        $damages = DamageMissingRecord::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->latest()
            ->take(3)
            ->get();

        return view('staff.dashboard', compact(
            'totalInventory',
            'totalStockIn',
            'totalStockOut',
            'lowStockCount',
            'stockIns',
            'stockOuts',
            'damages'
        ));
    }
}