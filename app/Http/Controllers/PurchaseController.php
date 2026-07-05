<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Inventory;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    public function index(Request $request){
        $query = Purchase::query();

        if ($request->sort == 'asc') {
            $query->orderBy('item_name', 'asc');
        }

        if ($request->sort == 'desc') {
            $query->orderBy('item_name', 'desc');
        }

        if ($request->search){
            $query->where(function($q) use ($request){
                $q->where('purchase_id','like','%' . $request->search . '%')
                ->orWhere('item_name','like','%' . $request->search . '%')
                ->orWhere('quantity_purchased','like','%' . $request->search . '%')
                ->orWhere('purchase_cost','like','%' . $request->search . '%')
                ->orWhere('purchase_date','like','%' . $request->search . '%')
                ->orWhere('supplier_name','like','%' . $request->search . '%');
            });
        }

        if ($request->supplier_id && $request->supplier_id != 'All'){
            $query->where('supplier_id',$request->supplier_id);
        }

        $purchases = $query->get();
        $suppliers = Supplier::all();
        $inventories = Inventory::all();

        if(session('role') == 'staff'){
            return view('staff.purchase', compact('purchases','suppliers'));
        }

        return view('admin.purchase',compact('purchases','suppliers','inventories'));
    }

    public function create()
    {
        $inventories = Inventory::all();
        $suppliers = Supplier::all();

        $last = Purchase::orderBy('purchase_id','desc')->first();

        if($last)
        {
            $num = (int) substr($last->purchase_id,2) + 1;
        }
        else
        {
            $num = 1;
        }

        $purchaseId = 'PU' . str_pad($num,3,'0',STR_PAD_LEFT);
        return view('admin.purchase-create',compact('inventories','suppliers','purchaseId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required',
            'supplier_id' => 'required',
            'quantity_purchased' => 'required|integer|min:1',
            'purchase_cost' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'receipt_file' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'item_id.required' => 'Please select an item.',
            'supplier_id.required' => 'Please select a supplier.',
            'quantity_purchased.required' => 'Required.',
            'quantity_purchased.integer' => 'Must be a whole number.',
            'quantity_purchased.min' => 'Must be at least 1.',
            'purchase_cost.required' => 'Required.',
            'purchase_cost.numeric' => 'Must be a number.',
            'purchase_cost.min' => 'Cannot be negative.',
            'purchase_date.required' => 'Required.',
            'purchase_date.date' => 'Invalid purchase date.',
            'receipt_file.mimes' => 'Must be PDF, JPG, JPEG, or PNG.',
            'receipt_file.max' => 'Must not exceed 5MB.'
        ]);

        $item = Inventory::findOrFail($request->item_id);
        $supplier = Supplier::findOrFail($request->supplier_id);

        $receiptPath = null;

        if($request->hasFile('receipt_file'))
        {
            $receiptPath = $request
                ->file('receipt_file')
                ->store('receipts','public');
        }

        Purchase::create([
            'purchase_id' => strtoupper(trim($request->purchase_id)),
            'item_id' => $item->item_id,
            'item_name' => $item->item_name,
            'supplier_id' => $supplier->supplier_id,
            'supplier_name' => $supplier->supplier_name,
            'quantity_purchased' => $request->quantity_purchased,
            'purchase_cost' => $request->purchase_cost,
            'purchase_date' => $request->purchase_date,
            'receipt_file' => $receiptPath 
        ]);

        return redirect()
            ->route('purchase.index')
            ->with('success','Purchase added successfully.'
            );
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request,string $id){
        $purchase = Purchase::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
        'item_id' => 'required',
        'supplier_id' => 'required',
        'quantity_purchased' => 'required|integer|min:1',
        'purchase_cost' => 'required|numeric|min:0',
        'purchase_date' => 'required|date',
        'receipt_file' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120'
    ], [
        'item_id.required' => 'Please select an item.',
        'supplier_id.required' => 'Please select a supplier.',
        'quantity_purchased.required' => 'Required.',
        'quantity_purchased.integer' => 'Must be a whole number.',
        'quantity_purchased.min' => 'Must be at least 1.',
        'purchase_cost.required' => 'Required.',
        'purchase_cost.numeric' => 'Must be a number.',
        'purchase_cost.min' => 'Cannot be negative.',
        'purchase_date.required' => 'Required.',
        'purchase_date.date' => 'Invalid purchase date.',
        'receipt_file.mimes' => 'Must be PDF, JPG, JPEG, or PNG.',
        'receipt_file.max' => 'Must not exceed 5MB.'
    ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $item = Inventory::findOrFail($request->item_id);
        $supplier = Supplier::findOrFail($request->supplier_id);

        $receiptPath = $purchase->receipt_file;

        if($request->hasFile('receipt_file')){
            $receiptPath = $request
                ->file('receipt_file')
                ->store('receipts','public');
        }

        $purchase->update([
            'item_id' => $item->item_id,
            'item_name' => $item->item_name,
            'supplier_id' => $supplier->supplier_id,
            'supplier_name' => $supplier->supplier_name,
            'quantity_purchased' => $request->quantity_purchased,
            'purchase_cost' => $request->purchase_cost,
            'purchase_date' => $request->purchase_date,
            'receipt_file' => $receiptPath,
        ]);

        return redirect()
            ->route('purchase.index')
            ->with('success','Purchase updated successfully.');
    }

    public function destroy(string $id){
        Purchase::findOrFail($id)
            ->delete();

        return redirect()
            ->route('purchase.index')
            ->with('success','Purchase deleted successfully.');
    }
}