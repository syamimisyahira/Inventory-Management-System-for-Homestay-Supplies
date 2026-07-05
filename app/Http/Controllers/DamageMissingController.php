<?php

namespace App\Http\Controllers;

use App\Models\DamageMissingRecord;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DamageMissingController extends Controller
{
    public function index(Request $request)
    {
        $query = DamageMissingRecord::query();

        if ($request->sort == 'asc') {
            $query->orderBy('item_name', 'asc');
        }

        if ($request->sort == 'desc') {
            $query->orderBy('item_name', 'desc');
        }

        if ($request->search)
        {
            $query->where('item_name','like','%'.$request->search.'%')
                ->orWhere('reported_by','like','%'.$request->search.'%')
                ->orWhere('damage_report_id','like','%'.$request->search.'%')
                ->orWhere('quantity','like','%'.$request->search.'%')
                ->orWhere('report_date','like','%'.$request->search.'%')
                ->orWhere('report_notes','like','%'.$request->search.'%');
        }

        if ($request->report_type && $request->report_type != 'All')
        {
            $query->where('report_type',$request->report_type);
        }

        $records = $query->get();
        $inventories = Inventory::all();

        return view('admin.damage', compact('records', 'inventories'));
    }

    public function create()
    {
        $inventories = Inventory::all();

        return view('admin.damage-create',compact('inventories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required',
            'report_type' => 'required',
            'quantity' => 'required|integer|min:1',
            'report_date' => 'required|date',
            'report_notes' => 'nullable|string|max:255',
            'attachment_file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:5120'
        ], [
            'item_id.required' => 'Please select an item.',
            'report_type.required' => 'Please select a report type.',
            'quantity.required' => 'Required.',
            'quantity.integer' => 'Must be a whole number.',
            'quantity.min' => 'Must be at least 1.',
            'report_notes.max' => 'Cannot exceed 255 characters.',
            'report_date.required' => 'Required.',
            'report_date.date' => 'Invalid report date.',
            'attachment_file.mimes' => 'Must be JPG, JPEG, PNG, or PDF.',
            'attachment_file.max' => 'Must not exceed 5MB.'
        ]);

        $latest = DamageMissingRecord::orderBy('damage_report_id','desc')->first();

        if($latest)
        {
            $number =(int) substr($latest->damage_report_id,2) + 1;
        }
        else
        {
            $number = 1;
        }

        $damageId ='DM'.str_pad($number,3,'0',STR_PAD_LEFT);
        $item = Inventory::findOrFail($request->item_id);
        $fileName = null;

        if($request->hasFile('attachment_file'))
        {
            $fileName =time().'_'.
                $request
                ->attachment_file
                ->getClientOriginalName();

            $request
                ->attachment_file
                ->move(public_path('attachments'),$fileName);
        }

        DamageMissingRecord::create([
            'damage_report_id' => $damageId,
            'item_id' => $item->item_id,
            'item_name' => $item->item_name,
            'report_type' => $request->report_type,
            'quantity' => $request->quantity,
            'report_notes' => $request->report_notes,
            'attachment_file' => $fileName,
            'reported_by' => session('user_name'),
            'report_date' => $request->report_date
        ]);

        if(session('role') == 'staff'){
            return redirect()
                ->route('staff.damage')
                ->with('success','Record added successfully.');
        }

        return redirect()
            ->route('damage.index')
            ->with('success','Record added successfully.');
    }

    public function update(Request $request, string $id)
    {
        $record = DamageMissingRecord::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'report_type' => 'required',
            'quantity' => 'required|integer|min:1',
            'report_notes' => 'nullable|string|max:255',
            'report_date' => 'required|date',
            'attachment_file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:5120'
        ], [
            'report_type.required' => 'Please select a report type.',
            'quantity.required' => 'Required.',
            'quantity.integer' => 'Must be a whole number.',
            'quantity.min' => 'Quantity must be at least 1.',
            'report_notes.max' => 'Cannot exceed 255 characters.',
            'report_date.required' => 'Required.',
            'report_date.date' => 'Invalid report date.',
            'attachment_file.mimes' => 'Must be JPG, JPEG, PNG, or PDF.',
            'attachment_file.max' => 'Must not exceed 5MB.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $fileName = $record->attachment_file;

        if ($request->hasFile('attachment_file')) {
            $fileName = time().'_'.$request->attachment_file->getClientOriginalName();
            $request->attachment_file->move(public_path('attachments'), $fileName);
        }

        $record->update([
            'report_type' => $request->report_type,
            'quantity' => $request->quantity,
            'report_notes' => $request->report_notes,
            'report_date' => $request->report_date,
            'attachment_file' => $fileName
        ]);

        return redirect()
            ->route('damage.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(string $id)
    {
        DamageMissingRecord::findOrFail($id)->delete();

        return redirect()
            ->route('damage.index')
            ->with('success','Record deleted successfully.');
    }

    public function staffIndex(Request $request)
    {
        $query = DamageMissingRecord::query();

        if ($request->sort == 'asc') {
            $query->orderBy('item_name', 'asc');
        }

        if ($request->sort == 'desc') {
            $query->orderBy('item_name', 'desc');
        }

        if ($request->search)
        {
            $query->where('item_name','like','%'.$request->search.'%')
                ->orWhere('reported_by','like','%'.$request->search.'%')
                ->orWhere('damage_report_id','like','%'.$request->search.'%')
                ->orWhere('quantity','like','%'.$request->search.'%')
                ->orWhere('report_date','like','%'.$request->search.'%')
                ->orWhere('report_notes','like','%'.$request->search.'%');
        }

        if ($request->report_type && $request->report_type != 'All')
        {
            $query->where('report_type',$request->report_type);
        }

        $records = $query->get();
        return view('staff.damage', compact('records'));
    }

    public function staffCreate()
    {
        $inventories = Inventory::all();
        return view('staff.damage-create', compact('inventories'));
    }
}