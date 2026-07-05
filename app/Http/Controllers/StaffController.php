<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::query();

        if ($request->sort == 'asc') {
            $query->orderBy('full_name', 'asc');
        }

        if ($request->sort == 'desc') {
            $query->orderBy('full_name', 'desc');
        }

        if($request->search)
        {
            $query->where('staff_id','like','%'.$request->search.'%')
                  ->orWhere('full_name','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%')
                  ->orWhere('created_date','like','%'.$request->search.'%')
                  ->orWhere('phone_number','like','%'.$request->search.'%');
        }

        if($request->account_status && $request->account_status != 'All')
        {
            $query->where('account_status', $request->account_status);
        }

        $staffs = $query->get();
        return view('admin.staffs', compact('staffs'));
    }

    public function create()
    {
        $last = Staff::orderBy('staff_id', 'desc')->first();

        $nextNumber = $last
            ? intval(substr($last->staff_id,3)) + 1
            : 1;

        $staffId = 'STF'. str_pad($nextNumber,3,'0',STR_PAD_LEFT);
        return view('admin.staff-create', compact('staffId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255|regex:/^[A-Za-z\s@\']+$/',
            'email' => 'required|email|unique:staffs,email|unique:users,email',
            'phone_number' => ['required', 'regex:/^\d{3}-\d{7,8}$/'],
            'password' => 'required|min:6'
        ],[
            'full_name.required' => 'Required.',
            'full_name.regex' => 'Cannot be numbers.',
            'email.required' => 'Required.',
            'email.email' => 'Email must be valid.',
            'email.unique' => 'Email already exists.',
            'phone_number.required' => 'Required.',
            'phone_number.regex' => 'Invalid format.',
            'password.required' => 'Required.',
            'password.min' => 'Must be at least 6 characters.'
        ]);

        $lastStaff = Staff::orderBy('staff_id', 'desc')->first();
        
        $number = $lastStaff
            ? (int) substr($lastStaff->staff_id, 3) + 1
            : 1;

        $staffId = 'STF' . str_pad($number, 3, '0', STR_PAD_LEFT);
        $hashedPassword = bcrypt($request->password);

        Staff::create([
            'staff_id' => $staffId,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => $hashedPassword,
            'account_status' => 'Active',
            'created_date' => now()->format('Y-m-d')
        ]);

        User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => $hashedPassword
        ]);

        return redirect()
            ->route('staffs.index')
            ->with('success','Staff account created successfully.');
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request,string $id)
    {
        $staff = Staff::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255|regex:/^[A-Za-z\s@\']+$/',
            'email' => 'required|email',
            'phone_number' => ['required', 'regex:/^\d{3}-\d{7,8}$/'],
            'account_status' => 'required'
        ], [
            'full_name.required' => 'Required.',
            'full_name.regex' => 'Cannot be numbers.',
            'email.required' => 'Required.',
            'email.email' => 'Email must be valid.',
            'phone_number.required' => 'Required.',
            'phone_number.regex' => 'Invalid format.',
            'password.required' => 'Required.',
            'password.min' => 'Must be at least 6 characters.',
            'account_status.required' => 'Required.'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openModal', true)
                ->with('openModalId', $id);
        }

        $linkedUser =  User::where('email', trim($staff->email))
                    ->orWhere('name', trim($staff->full_name))
                    ->first();

        $staff->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'account_status' => $request->account_status
        ]);

        if ($linkedUser) {
            $linkedUser->update([
                'name' => $request->full_name,
                'email'=> $request->email           
                ]);
        }

        return redirect()
            ->route('staffs.index')
            ->with('success','Staff updated successfully.');
    }

    public function destroy(string $id)
    {
        $staff = Staff::findOrFail($id);

        $linkedUser = User::where('email', trim($staff->email))
                    ->orWhere('name', trim($staff->full_name))
                    ->first();

        if ($linkedUser) {
            $linkedUser->delete();
        }

        $staff->delete();

        return redirect()
            ->route('staffs.index')
            ->with('success','Staff deleted successfully.');
    }
}