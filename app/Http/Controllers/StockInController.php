<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Inventory;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StockInController extends Controller
{
    public function index(Request $request)
    {
        if(session('role') == 'staff'){
            return $this->staffIndex($request);
        }

        $records = StockIn::with(['inventory', 'supplier']);

        if ($request->search) {
            $records->where(function ($query) use ($request) {
                $query->where('stock_in_id', 'like', '%' . $request->search . '%')
                    ->orWhere('item_id', 'like', '%' . $request->search . '%')
                    ->orWhere('supplier_id', 'like', '%' . $request->search . '%')
                    ->orWhere('quantity_added', 'like', '%' . $request->search . '%')
                    ->orWhere('recorded_by', 'like', '%' . $request->search . '%')
                    ->orWhere('stock_in_date', 'like', '%' . $request->search . '%')
                    ->orWhereHas('inventory', function ($q) use ($request) {
                        $q->where('item_name', 'like', '%' . $request->search . '%');
                    })
                    ->orWhereHas('supplier', function ($q) use ($request) {
                        $q->where('supplier_name', 'like', '%' . $request->search . '%');
                    });
            });
        }
        

        $suppliers = Supplier::all();
        if ($request->date_filter == 'today') {
            $records->whereDate('stock_in_date', now());
        }

        if ($request->date_filter == 'week') {
            $records->whereBetween('stock_in_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }

        if ($request->date_filter == 'month') {
            $records->whereMonth('stock_in_date', now()->month)
                    ->whereYear('stock_in_date', now()->year);
        }
        
        $records = $records->get();
        return view('admin.stockin', compact('records', 'suppliers'));
    }

    public function staffIndex(Request $request)
    {
        $records = StockIn::with(['inventory', 'supplier']);

        if ($request->sort == 'asc') {
            $records->join('inventories', 'stock_ins.item_id', '=', 'inventories.item_id')
                    ->orderBy('inventories.item_name', 'asc')
                    ->select('stock_ins.*');
        }

        if ($request->sort == 'desc') {
            $records->join('inventories', 'stock_ins.item_id', '=', 'inventories.item_id')
                    ->orderBy('inventories.item_name', 'desc')
                    ->select('stock_ins.*');
        }

        if ($request->search) {
            $records->where(function ($query) use ($request) {
                $query->where('stock_in_id', 'like', '%' . $request->search . '%')
                    ->orWhere('item_id', 'like', '%' . $request->search . '%')
                    ->orWhere('supplier_id', 'like', '%' . $request->search . '%')
                    ->orWhere('recorded_by', 'like', '%' . $request->search . '%')
                    ->orWhere('quantity_added', 'like', '%' . $request->search . '%')
                    ->orWhere('stock_in_date', 'like', '%' . $request->search . '%')
                    ->orWhereHas('inventory', function ($q) use ($request) {
                        $q->where('item_name', 'like', '%' . $request->search . '%');
                    })
                    ->orWhereHas('supplier', function ($q) use ($request) {
                        $q->where('supplier_name', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->date_filter == 'today') {
            $records->whereDate('stock_in_date', now());
        }

        if ($request->date_filter == 'week') {
            $records->whereBetween('stock_in_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }

        if ($request->date_filter == 'month') {
            $records->whereMonth('stock_in_date', now()->month)
                    ->whereYear('stock_in_date', now()->year);
        }

        $records = $records->get();
        return view('staff.stockin', compact('records'));
    }

    public function create()
    {
        $items = Inventory::all();
        $suppliers = Supplier::all();
        $last = StockIn::orderBy('stock_in_id','desc')->first();

        if($last)
        {
            $num = (int) substr($last->stock_in_id,2) + 1;
        }
        else
        {
            $num = 1;
        }

        $stockInId = 'SI'.str_pad($num,3,'0',STR_PAD_LEFT);
        return view('admin.stockin-create',compact('items','suppliers','stockInId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required',
            'quantity_added' => 'required|integer|min:1',
            'stock_in_date' => 'required|date',
            'supplier_id' => 'required'
        ], [
            'item_id.required' => 'Required.',
            'quantity_added.required' => 'Required.',
            'quantity_added.integer' => 'Must be a number.',
            'quantity_added.min' => 'Must be at least 1.',
            'stock_in_date.required' => 'Required.',
            'stock_in_date.date' => 'Please enter a valid date.',
            'supplier_id.required' => 'Required.'
        ]);

        $item = Inventory::find($request->item_id);

        StockIn::create([
            'stock_in_id' => $request->stock_in_id,
            'item_id' => $request->item_id,
            'quantity_added' => $request->quantity_added,
            'stock_in_date' => $request->stock_in_date,
            'supplier_id' => $request->supplier_id,
            'recorded_by' => session('user_name')
        ]);

        $item->quantity += $request->quantity_added;
        $item->save();

        if(session('role') == 'staff'){
            return redirect()
                ->route('staff.stockin')
                ->with('success','Stock in recorded successfully.');
        }

        return redirect()
            ->route('stockin.index')
            ->with('success','Stock in recorded successfully.');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity_added' => 'required|integer|min:1',
            'stock_in_date' => 'required|date',
            'supplier_id' => 'required'
        ], [
            'quantity_added.required' => 'Required.',
            'quantity_added.integer' => 'Must be a number.',
            'quantity_added.min' => 'Must be at least 1.',
            'stock_in_date.required' => 'Required.',
            'stock_in_date.date' => 'Please enter a valid date.',
            'supplier_id.required' => 'Required.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $record = StockIn::findOrFail($id);
        $item = Inventory::find($record->item_id);

        $oldQty = $record->quantity_added;
        $newQty = $request->quantity_added;

        $difference = $newQty - $oldQty;

        $item->quantity += $difference;
        $item->save();

        $record->update([
            'quantity_added' => $newQty,
            'stock_in_date' => $request->stock_in_date,
            'supplier_id' => $request->supplier_id
        ]);

        return redirect()
            ->route('stockin.index')
            ->with('success', 'Stock in updated successfully.');
    }

    public function destroy($id)
    {
        $record = StockIn::findOrFail($id);

        $inventory = Inventory::where('item_id', $record->item_id)->first();

        if ($inventory) {
            $inventory->quantity -= $record->quantity_added;
            $inventory->save();
        }

        $record->delete();
        return redirect()->route('stockin.index')
            ->with('success', 'Stock in record deleted successfully.');
    }

    public function staffCreate()
    {
        $items = Inventory::all();
        $suppliers = Supplier::all();
        $last = StockIn::orderBy('stock_in_id','desc')->first();

        if($last){
            $num = (int) substr($last->stock_in_id,2) + 1;
        } else {
            $num = 1;
        }

        $stockInId = 'SI'.str_pad($num,3,'0',STR_PAD_LEFT);

        return view('staff.stockin-create', compact(
            'items',
            'suppliers',
            'stockInId'
        ));
    }
}