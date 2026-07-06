<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\Purchase;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\DamageMissingRecord;
use Illuminate\Support\Facades\Validator;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::query();

        if($request->category && $request->category != 'All')
        {
            $query->where('category', $request->category);
        }

        if ($request->sort_name == 'asc') {
            $query->orderBy('item_name', 'asc');
        }

        if ($request->sort_name == 'desc') {
            $query->orderBy('item_name', 'desc');
        }

        if ($request->sort_id == 'asc') {
            $query->orderBy('item_id', 'asc');
        }

        if ($request->sort_id == 'desc') {
            $query->orderBy('item_id', 'desc');
        }

        if($request->search)
        {
            $query->where(function($q) use ($request)
            {
                $q->where('item_id', 'like', '%'.$request->search.'%')
                ->orWhere('item_name', 'like', '%'.$request->search.'%')
                ->orWhere('item_description', 'like', '%'.$request->search.'%');
            });
        }

        $query->orderBy('created_at', 'asc');
        $inventories = $query->get();

        if(session('role') == 'staff'){
            return view('staff.inventory', compact('inventories'));
        }

        return view('admin.inventory', compact('inventories'));
    }

    public function create()
    {
        return view('admin.inventory-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/&()@\']+$/',
            'category' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'minimum_quantity' => 'required|integer|min:1|lte:quantity',
            'item_description' => 'nullable|string|max:255'
        ], [
            'item_name.required' => 'Required.',
            'item_name.regex' => 'Cannot be numbers only.',
            'category.required' => 'Required.',
            'quantity.required' => 'Required.',
            'quantity.integer' => 'Must be a number.',
            'quantity.min' => 'Must be at least 0.',
            'minimum_quantity.required' => 'Required.',
            'minimum_quantity.integer' => 'Must be a number.',
            'minimum_quantity.min' => 'Must be at least 1.',
            'minimum_quantity.lte' => 'Cannot be greater than quantity.'
        ]);

        // Generate item ID based on category
        $prefix = '';

        if ($request->category == 'Kitchen') {
            $prefix = 'KIT';
        } elseif ($request->category == 'Linen') {
            $prefix = 'LIN';
        } elseif ($request->category == 'Toiletries') {
            $prefix = 'TLT';
        } elseif ($request->category == 'Food Supplies') {
            $prefix = 'FDS';
        } elseif ($request->category == 'Cleaning') {
            $prefix = 'CLE';
        }

        $lastItem = Inventory::where('item_id', 'like', $prefix . '%')
            ->orderBy('item_id', 'desc')
            ->first();

        if ($lastItem) {
            $number = (int) substr($lastItem->item_id, 3) + 1;
        } else {
            $number = 1;
        }

        $item_id = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);

        Inventory::create([
            'item_id' => $item_id,
            'item_name' => $request->item_name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'minimum_quantity' => $request->minimum_quantity,
            'item_description' => $request->item_description,
            'created_date' => now()->toDateString()
        ]);

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Item added successfully.');
        }

        public function edit(string $id)
        {
            $inventory = Inventory::findOrFail($id);
            return view('admin.inventory-edit', compact('inventory'));
        }

        public function update(Request $request, string $id)
        {
            $inventory = Inventory::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'item_name' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/&()@\']+$/',
                'category' => 'required|string',
                'quantity' => 'required|integer|min:0',
                'minimum_quantity' => 'required|integer|min:1|lte:quantity',
                'item_description' => 'nullable|string|max:255'
            ], [
                'item_name.required' => 'Required.',
                'item_name.regex' => 'Cannot be numbers only.',
                'item_description.max' => 'Cannot exceed 255 characters.',
                'quantity.required' => 'Required.',
                'quantity.integer' => 'Must be a number.',
                'quantity.min' => 'Must be at least 0.',
                'minimum_quantity.required' => 'Required.',
                'minimum_quantity.integer' => 'Must be a number.',
                'minimum_quantity.min' => 'Must be at least 1.',
                'minimum_quantity.lte' => 'Cannot be greater than quantity.'
            ]);

            if ($validator->fails()) {
                return back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('openModal', true)
                    ->with('openModalId', $id);
            }

            $inventory->update([
                'item_name' => $request->item_name,
                'category' => $request->category,
                'quantity' => $request->quantity,
                'minimum_quantity' => $request->minimum_quantity,
                'item_description' => $request->item_description
            ]);

            return redirect()
                ->route('inventory.index')
                ->with('success', 'Item updated successfully.');
        }

    public function destroy(string $id)
    {
        $hasPurchase = Purchase::where('item_id', $id)->exists();
        $hasStockIn = StockIn::where('item_id', $id)->exists();
        $hasStockOut = StockOut::where('item_id', $id)->exists();
        $hasDamage = DamageMissingRecord::where('item_id', $id)->exists();

        if ($hasPurchase || $hasStockIn || $hasStockOut || $hasDamage) {
            return redirect()
                ->route('inventory.index')
                ->with('error', 'Cannot delete this inventory item because it is currently used in other records.');
        }
        
        $inventory = Inventory::findOrFail($id);
        $inventory->delete();

        return redirect()
            ->route('inventory.index')
            ->with('success','Item deleted successfully.');
    }
}