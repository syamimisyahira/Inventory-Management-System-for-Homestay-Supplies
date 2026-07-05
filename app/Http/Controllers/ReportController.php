<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\DamageMissingRecord;
use App\Models\HomestayUnit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $records = collect();
        $type = $request->report_type;
        $homestays = collect();

        $units = HomestayUnit::all();
        $suppliers = Supplier::all();

        $months = StockOut::selectRaw('MONTH(stock_out_date) as month')
            ->distinct()
            ->orderBy('month')
            ->pluck('month');

        $years = StockOut::selectRaw('YEAR(stock_out_date) as year')
            ->distinct()
            ->orderBy('year')
            ->pluck('year');

        // only validate if user submitted the form
        if ($request->has('report_type') || $request->has('month') || $request->has('year') || $request->has('unit')) {

            if (!$request->report_type) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select report type first.'
                ]);
            }

            if (!$request->month) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select month first.'
                ]);
            }

            if (!$request->year) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select year first.'
                ]);
            }

            if ($request->report_type == 'Stock Out Report' && !$request->unit) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select homestay unit first.'
                ]);
            }
        }

        // Inventory Report
        if ($type == 'Inventory Report') {
            $records = Inventory::all();
        }

        // Purchase Report
        elseif ($type == 'Purchase Report') {
            $query = Purchase::with('supplier');

            $query->whereMonth('purchase_date', $request->month)
                  ->whereYear('purchase_date', $request->year);

            $records = $query->get();
        }

        // Stock In Report
        elseif ($type == 'Stock In Report') {
            $query = StockIn::with(['inventory', 'supplier']);

            $query->whereMonth('stock_in_date', $request->month)
                  ->whereYear('stock_in_date', $request->year);

            $records = $query->get();
        }

        // Stock Out Report
        elseif ($type == 'Stock Out Report') {
            $query = StockOut::with(['inventory', 'homestay']);
            $homestays = HomestayUnit::all();

            $query->whereMonth('stock_out_date', $request->month)
                  ->whereYear('stock_out_date', $request->year);

            if ($request->unit && $request->unit != 'All') {
                $query->where('homestay_unit_id', $request->unit);
            }

            $records = $query->get();
        }

        // Damage / Missing Report
        elseif ($type == 'Damage/Missing Report') {
            $query = DamageMissingRecord::query();

            $query->whereMonth('report_date', $request->month)
                  ->whereYear('report_date', $request->year);

            $records = $query->get();
        }

        return view('admin.reports', compact(
            'records',
            'type',
            'units',
            'months',
            'years',
            'homestays',
            'suppliers'
        ));
    }

    public function export(Request $request)
    {
        $type = $request->report_type;
        $records = collect();
        $homestays = collect();

        $units = HomestayUnit::all();
        $suppliers = Supplier::all();
        

        if (!$request->report_type) {
            return back()->withInput()->withErrors([
                'filter' => 'Please select report type first before export.'
            ]);
        }

        if (!$request->month) {
            return back()->withInput()->withErrors([
                'filter' => 'Please select month first before export.'
            ]);
        }

        if (!$request->year) {
            return back()->withInput()->withErrors([
                'filter' => 'Please select year first before export.'
            ]);
        }

        if ($request->report_type == 'Stock Out Report' && !$request->unit) {
            return back()->withInput()->withErrors([
                'filter' => 'Please select homestay unit first before export.'
            ]);
        }

        // Inventory Report
        if ($type == 'Inventory Report') {
            $records = Inventory::all();
        }

        // Purchase Report
        elseif ($type == 'Purchase Report') {
            $query = Purchase::with('supplier');

            $query->whereMonth('purchase_date', $request->month)
                  ->whereYear('purchase_date', $request->year);

            $records = $query->get();
        }

        // Stock In Report
        elseif ($type == 'Stock In Report') {
            $query = StockIn::with(['inventory', 'supplier']);

            $query->whereMonth('stock_in_date', $request->month)
                  ->whereYear('stock_in_date', $request->year);

            $records = $query->get();
        }

        // Stock Out Report
        elseif ($type == 'Stock Out Report') {
            $query = StockOut::with(['inventory', 'homestay']);
            $homestays = HomestayUnit::all();

            $query->whereMonth('stock_out_date', $request->month)
                  ->whereYear('stock_out_date', $request->year);

            if ($request->unit && $request->unit != 'All') {
                $query->where('homestay_unit_id', $request->unit);
            }

            $records = $query->get();
        }

        // Damage / Missing Report
        elseif ($type == 'Damage/Missing Report') {
            $query = DamageMissingRecord::query();

            $query->whereMonth('report_date', $request->month)
                  ->whereYear('report_date', $request->year);

            $records = $query->get();
        }

        $pdf = Pdf::loadView('admin.report-pdf', compact(
            'records',
            'type',
            'homestays',
            'suppliers'
        ));

        return $pdf->download('report.pdf');
    }

    public function staffIndex(Request $request)
    {
        $records = collect();
        $type = $request->report_type;
        $homestays = collect();

        $units = HomestayUnit::all();
        $suppliers = Supplier::all();

        $months = StockOut::selectRaw('MONTH(stock_out_date) as month')
            ->distinct()
            ->orderBy('month')
            ->pluck('month');

        $years = StockOut::selectRaw('YEAR(stock_out_date) as year')
            ->distinct()
            ->orderBy('year')
            ->pluck('year');

        // same validation as admin
        if ($request->has('report_type') || $request->has('month') || $request->has('year') || $request->has('unit')){

            if (!$request->report_type) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select report type first.'
                ]);
            }

            if (!$request->month) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select month first.'
                ]);
            }

            if (!$request->year) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select year first.'
                ]);
            }

            if ($request->report_type == 'Stock Out Report' && !$request->unit) {
                return back()->withInput()->withErrors([
                    'filter' => 'Please select homestay unit first.'
                ]);
            }
        }

        // same report logic
        if ($type == 'Inventory Report') {
            $records = Inventory::all();
        }

        elseif ($type == 'Purchase Report') {
            $records = Purchase::whereMonth('purchase_date', $request->month)
                ->whereYear('purchase_date', $request->year)
                ->get();
        }

        elseif ($type == 'Stock In Report') {
            $records = StockIn::with(['inventory','supplier'])
                ->whereMonth('stock_in_date', $request->month)
                ->whereYear('stock_in_date', $request->year)
                ->get();
        }

        elseif ($type == 'Stock Out Report') {
            $query = StockOut::with(['inventory','homestay']);
            $homestays = HomestayUnit::all();

            $query->whereMonth('stock_out_date', $request->month)
                ->whereYear('stock_out_date', $request->year);

            if ($request->unit && $request->unit != 'All') {
                $query->where('homestay_unit_id', $request->unit);
            }

            $records = $query->get();
        }

        elseif ($type == 'Damage/Missing Report') {
            $records = DamageMissingRecord::whereMonth('report_date', $request->month)
                ->whereYear('report_date', $request->year)
                ->get();
        }

        return view('staff.reports', compact(
            'records',
            'type',
            'units',
            'months',
            'years',
            'homestays',
            'suppliers'
        ));
    }
}