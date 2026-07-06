<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomestayUnit;
use App\Models\StockOut;
use Illuminate\Support\Facades\Validator;

class HomestayUnitController extends Controller
{
    public function index(Request $request)
    {
        $query = HomestayUnit::query();

        if ($request->sort == 'asc') {
            $query->orderBy('unit_name', 'asc');
        }

        if ($request->sort == 'desc') {
            $query->orderBy('unit_name', 'desc');
        }

        if($request->search){
            $query->where('unit_name','like','%'.$request->search.'%')
                  ->orWhere('homestay_unit_id','like','%'.$request->search.'%')
                  ->orWhere('unit_location','like','%'.$request->search.'%');
        }

        if ($request->status) {
            $query->where('unit_status', $request->status);
        }

        $homestays = $query->get();

        if(session('role') == 'staff'){
            return view('staff.homestay', compact('homestays'));
        }

        return view('admin.homestay', compact('homestays'));
    }

    public function create()
    {
        $last = HomestayUnit::orderBy('homestay_unit_id', 'desc')->first();

        if ($last) {
            $number = intval(substr($last->homestay_unit_id, 2)) + 1;
        } else {
            $number = 1;
        }

        $unitId = 'HU' . str_pad($number, 3, '0', STR_PAD_LEFT);
        return view('admin.homestay-create', compact('unitId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_name' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/&()@\']+$/',
            'unit_location' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/#&()@\']+$/'
        ], [
            'unit_name.required' => 'Required.',
            'unit_name.regex' => 'Cannot be numbers only.',
            'unit_location.regex' => 'Cannot be numbers only.',
            'unit_location.required' => 'Required.'
        ]);

        HomestayUnit::create([
            'homestay_unit_id' => strtoupper($request->homestay_unit_id),
            'unit_name' => $request->unit_name,
            'unit_location' => $request->unit_location,
            'unit_status' => $request->unit_status,
            'created_date' => now()->toDateString()
        ]);

        return redirect()
            ->route('homestay.index')
            ->with('success','Homestay Unit added successfully.');
    }

    public function update(Request $request, string $id)
    {
        $homestay = HomestayUnit::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'unit_name' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/&()@\']+$/',
            'unit_location' => 'required|string|max:255|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-\.,\/#&()@\']+$/',
            'unit_status' => 'required'
        ], [
            'unit_name.required' => 'Required.',
            'unit_name.regex' => 'Cannot be numbers only.',
            'unit_location.required' => 'Required.',
            'unit_location.regex' => 'Cannot be numbers only.',
            'unit_status.required' => 'Status is required.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $homestay->update([
            'unit_name' => $request->unit_name,
            'unit_location' => $request->unit_location,
            'unit_status' => $request->unit_status
        ]);

        return redirect()
            ->route('homestay.index')
            ->with('success','Homestay Unit updated successfully.');
    }

    public function destroy(string $id)
    {
        $hasStockOut = StockOut::where('homestay_unit_id', $id)->exists();

        if ($hasStockOut) {
            return redirect()
                ->route('homestay.index')
                ->with('error', 'Cannot delete this homestay unit because it is used in Stock Out records.');
        }

        $homestay = HomestayUnit::findOrFail($id);
        $homestay->delete();

        return redirect()
            ->route('homestay.index')
            ->with('success','Homestay Unit deleted successfully.');
    }
}    