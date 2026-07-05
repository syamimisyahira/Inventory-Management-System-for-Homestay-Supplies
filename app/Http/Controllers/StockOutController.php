<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Inventory;
use App\Models\HomestayUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StockOutController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') == 'staff') {
            return $this->staffIndex($request);
        }

        $query = StockOut::with(['inventory', 'homestay']);

        if ($request->sort == 'asc') {
            $query->join('inventories', 'stock_outs.item_id', '=', 'inventories.item_id')
                ->orderBy('inventories.item_name', 'asc')
                ->select('stock_outs.*');
        }

        if ($request->sort == 'desc') {
            $query->join('inventories', 'stock_outs.item_id', '=', 'inventories.item_id')
                ->orderBy('inventories.item_name', 'desc')
                ->select('stock_outs.*');
        }

        if ($request->search) {
            $query->where('stock_out_id', 'like', '%' . $request->search . '%')
                ->orWhere('item_id', 'like', '%' . $request->search . '%')
                ->orWhere('recorded_by', 'like', '%' . $request->search . '%')
                ->orWhere('quantity_used', 'like', '%' . $request->search . '%')
                ->orWhere('stock_out_date', 'like', '%' . $request->search . '%')
                ->orWhereHas('inventory', function ($q) use ($request) {
                    $q->where('item_name', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('homestay', function ($q) use ($request) {
                    $q->where('homestay_unit_id', 'like', '%' . $request->search . '%')
                      ->orWhere('unit_name', 'like', '%' . $request->search . '%');
                });
        }

        if ($request->unit_filter) {
            $query->where('homestay_unit_id', $request->unit_filter);
        }

        $records = $query->get();
        $units = HomestayUnit::all();
        $items = Inventory::all();

        return view('admin.stockout', compact('records', 'units', 'items'));
    }

    public function create()
    {
        $last = StockOut::orderBy('stock_out_id', 'desc')->first();

        if ($last) {
            $number = intval(substr($last->stock_out_id, 2)) + 1;
        } else {
            $number = 1;
        }

        $stockOutId = 'SO' . str_pad($number, 3, '0', STR_PAD_LEFT);

        $items = Inventory::all();
        $units = HomestayUnit::all();

        return view('admin.stockout-create', compact(
            'stockOutId',
            'items',
            'units'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stock_out_id' => 'required',
            'item_id' => 'required',
            'quantity_used' => 'required|integer|min:1',
            'stock_out_date' => 'required|date',
            'homestay_unit_id' => 'required'
        ], [
            'item_id.required' => 'Item is required.',
            'quantity_used.required' => 'Required.',
            'quantity_used.integer' => 'Must be a number.',
            'quantity_used.min' => 'Must be at least 1.',
            'stock_out_date.required' => 'Required.',
            'stock_out_date.date' => 'Please enter a valid date.',
            'homestay_unit_id.required' => 'Required.'
        ]);

        $inventory = Inventory::where(
            'item_id',
            $request->item_id
        )->first();

        if ($request->quantity_used > $inventory->quantity) {
            return back()->withErrors([
                'quantity_used' => 'Not enough stock available.'
            ])->withInput();
        }

        StockOut::create([
            'stock_out_id' => $request->stock_out_id,
            'item_id' => $request->item_id,
            'quantity_used' => $request->quantity_used,
            'stock_out_date' => $request->stock_out_date,
            'homestay_unit_id' => $request->homestay_unit_id,
            'recorded_by' => session('user_name')
        ]);

        $inventory->quantity -= $request->quantity_used;
        $inventory->save();

        if (session('role') == 'staff') {
            return redirect()
                ->route('staff.stockout')
                ->with('success', 'Stock out recorded successfully.');
        }

        return redirect()
            ->route('stockout.index')
            ->with('success', 'Stock out recorded successfully.');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity_used' => 'required|integer|min:1',
            'stock_out_date' => 'required|date',
            'homestay_unit_id' => 'required'
        ], [
            'quantity_used.required' => 'Required.',
            'quantity_used.integer' => 'Must be a number.',
            'quantity_used.min' => 'Must be at least 1.',
            'stock_out_date.required' => 'Required.',
            'stock_out_date.date' => 'Please enter a valid date.',
            'homestay_unit_id.required' => 'Required.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $record = StockOut::findOrFail($id);

        $inventory = Inventory::where('item_id',$record->item_id)->first();

        $oldQuantity = $record->quantity_used;
        $newQuantity = $request->quantity_used;

        $difference = $newQuantity - $oldQuantity;

        if ($difference > $inventory->quantity) {
            return back()->withErrors(['quantity_used' => 'Not enough stock available.'])->withInput();
        }

        $inventory->quantity -= $difference;
        $inventory->save();

        $record->update([
            'quantity_used' => $newQuantity,
            'stock_out_date' => $request->stock_out_date,
            'homestay_unit_id' => $request->homestay_unit_id
        ]);

        if (session('role') == 'staff') {
            return redirect()
                ->route('staff.stockout')
                ->with('success', 'Stock out updated successfully.');
        }

        return redirect()
            ->route('stockout.index')
            ->with('success', 'Stock out updated successfully.');
    }

    public function destroy($id)
    {
        $record = StockOut::findOrFail($id);

        $inventory = Inventory::where('item_id',$record->item_id)->first();

        if ($inventory) {
            $inventory->quantity += $record->quantity_used;
            $inventory->save();
        }

        $record->delete();

        if (session('role') == 'staff') {
            return redirect()
                ->route('staff.stockout')
                ->with('success', 'Stock out record deleted successfully.');
        }

        return redirect()
            ->route('stockout.index')
            ->with('success', 'Stock out record deleted successfully.');
    }

    public function staffIndex(Request $request)
    {
        $query = StockOut::with(['inventory', 'homestay']);

        if ($request->search) {
            $query->where('stock_out_id', 'like', '%' . $request->search . '%')
                ->orWhere('item_id', 'like', '%' . $request->search . '%')
                ->orWhere('recorded_by', 'like', '%' . $request->search . '%')
                ->orWhere('quantity_used', 'like', '%' . $request->search . '%')
                ->orWhere('stock_out_date', 'like', '%' . $request->search . '%')
                ->orWhereHas('inventory', function ($q) use ($request) {
                    $q->where('item_name', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('homestay', function ($q) use ($request) {
                    $q->where('homestay_unit_id', 'like', '%' . $request->search . '%')
                      ->orWhere('unit_name', 'like', '%' . $request->search . '%');
                });
        }

        if ($request->sort == 'asc') {
            $query->join('inventories', 'stock_outs.item_id', '=', 'inventories.item_id')
                ->orderBy('inventories.item_name', 'asc')
                ->select('stock_outs.*');
        }

        if ($request->sort == 'desc') {
            $query->join('inventories', 'stock_outs.item_id', '=', 'inventories.item_id')
                ->orderBy('inventories.item_name', 'desc')
                ->select('stock_outs.*');
        }

        if ($request->unit_filter) {
            $query->where('homestay_unit_id', $request->unit_filter);
        }

        $records = $query->get();
        $units = HomestayUnit::all();
        $items = Inventory::all();

        return view('staff.stockout', compact(
            'records',
            'units',
            'items'
        ));
    }

    public function staffCreate()
    {
        $last = StockOut::orderBy('stock_out_id', 'desc')->first();

        if ($last) {
            $number = intval(substr($last->stock_out_id, 2)) + 1;
        } else {
            $number = 1;
        }

        $stockOutId = 'SO' . str_pad($number, 3, '0', STR_PAD_LEFT);

        $items = Inventory::all();
        $units = HomestayUnit::all();

        return view('staff.stockout-create', compact(
            'stockOutId',
            'items',
            'units'
        ));
    }
}