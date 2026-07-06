<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\StockIn;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();
        if ($request->search) {
            $query->where('supplier_name', 'like', '%' . $request->search . '%')
                  ->orWhere('supplier_id', 'like', '%'.$request->search.'%')
                  ->orWhere('supplier_phone', 'like', '%'.$request->search.'%')
                  ->orWhere('supplier_address', 'like', '%'.$request->search.'%')
                  ->orWhere('supplier_email', 'like', '%'.$request->search.'%');
        }

        if ($request->sort == 'asc') {
            $query->orderBy('supplier_name', 'asc');
        }

        if ($request->sort == 'desc') {
            $query->orderBy('supplier_name', 'desc');
        }

        $suppliers = $query->get();
        if(session('role') == 'staff'){
            return view('staff.suppliers', compact('suppliers'));
        }
        return view('admin.suppliers', compact('suppliers'));
    }

    public function create()
    {
        $last = Supplier::orderBy('supplier_id', 'desc')->first();

        if ($last) {
            $number = intval(substr($last->supplier_id, 3)) + 1;
        } else {
            $number = 1;
        }

        $supplierId = 'SUP' . str_pad($number, 3, '0', STR_PAD_LEFT);
        return view('admin.supplier-create', compact('supplierId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s&@\'\.\-]+$/',
            'supplier_phone' => ['required', 'regex:/^\d{3}-\d{7,8}$/'],
            'supplier_email' => 'required|email',
            'supplier_address' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/#&()@\']+$/'
        ], [
            'supplier_name.required' => 'Required.',
            'supplier_name.regex' => 'Cannot be numbers only.',
            'supplier_phone.required' => 'Required.',
            'supplier_phone.regex' => 'Invalid format.',
            'supplier_email.required' => 'Required.',
            'supplier_email.email' => 'Must include "@".',
            'supplier_address.required' => 'Required.',
            'supplier_address.regex' => 'Cannot be numbers only.'
        ]);

        Supplier::create([
            'supplier_id' => strtoupper($request->supplier_id),
            'supplier_name' => $request->supplier_name,
            'supplier_phone' => $request->supplier_phone,
            'supplier_email' => $request->supplier_email,
            'supplier_address' => $request->supplier_address,
            'created_date' => now()->toDateString()
        ]);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier added successfully.');
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('admin.supplier-edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'supplier_name' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/&()@\']+$/',
            'supplier_phone' => ['required', 'regex:/^\d{3}-\d{7,8}$/'],
            'supplier_email' => 'required|email',
            'supplier_address' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/#&()@\']+$/'
        ], [
            'supplier_name.required' => 'Required.',
            'supplier_name.regex' => 'Cannot be numbers only.',
            'supplier_phone.required' => 'Required.',
            'supplier_phone.regex' => 'Invalid format.',
            'supplier_email.required' => 'Required.',
            'supplier_email.email' => 'Must include "@".',
            'supplier_address.required' => 'Required.',
            'supplier_address.regex' => 'Cannot be numbers only.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $supplier->update([
            'supplier_name' => $request->supplier_name,
            'supplier_phone' => $request->supplier_phone,
            'supplier_email' => $request->supplier_email,
            'supplier_address' => $request->supplier_address
        ]);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(string $id)
    {
        $hasPurchase = Purchase::where('supplier_id', $id)->exists();
        $hasStockIn = StockIn::where('supplier_id', $id)->exists();

        if ($hasPurchase || $hasStockIn) {
            return redirect()
                ->route('suppliers.index')
                ->with('error', 'Cannot delete this supplier because it is currently used in Purchase or Stock In records.');
        }

        Supplier::findOrFail($id)->delete();
        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}