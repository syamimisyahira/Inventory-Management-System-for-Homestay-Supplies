<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        if (session('role') == 'admin') {
            $user = Admin::findOrFail(session('user_id'));
        } else {
            $user = Staff::findOrFail(session('user_id'));
        }

        return view('admin.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $request->merge([
            'email' => trim($request->email),
            'phone_number' => trim($request->phone_number)
        ]);

        $request->validate([
            'full_name' => 'required|string|max:255|regex:/^[A-Za-z\s@\']+$/',
            'email' => 'required|email',
            'phone_number' => 'required|regex:/^\d{3}-\d{7,8}$/',

            'old_password' => 'nullable|required_with:new_password,confirm_password',
            'new_password' => 'nullable|min:6|required_with:old_password,confirm_password|different:old_password',
            'confirm_password' => 'nullable|required_with:old_password,new_password|same:new_password'
        ], [
            'full_name.required' => 'Required.',
            'full_name.regex' => 'Cannot be numbers.',
            'email.required' => 'Required.',
            'email.email' => 'Invalid email format.',
            'phone_number.required' => 'Required.',
            'phone_number.regex' => 'Invalid format.',

            'old_password.required_with' => 'Required.',
            'new_password.required_with' => 'Required.',
            'new_password.min' => 'At least 6 characters.',
            'new_password.different' => 'Cannot be same as old password.',
            'confirm_password.required_with' => 'Required.',
            'confirm_password.same' => 'Confirm password does not match.'
        ]);

        if (session('role') == 'admin') {
            $user = Admin::findOrFail(session('user_id'));
        } else {
            $user = Staff::findOrFail(session('user_id'));
        }

        $linkedUser = User::where('email', trim($user->email))
                  ->orWhere('name', trim($user->full_name))
                  ->first();

        $updateData = [
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number
        ];

        if ($request->filled('old_password') || $request->filled('new_password') || $request->filled('confirm_password')) {
            if (!Hash::check($request->old_password, $user->password)) {
                return back()->withErrors([
                    'old_password' => 'Old password does not match.'
                ])->withInput();
            }

            $updateData['password'] = bcrypt($request->new_password);
        }

        $user->update($updateData);

        if ($linkedUser) {
            $linkedUser->update([
                'name' => $request->full_name,
                'email' => $request->email,
                'password' => $updateData['password'] ?? $linkedUser->password
            ]);
        }

        session([
            'user_name' => $request->full_name
        ]);

        return back()->with('success','Profile updated successfully.');
    }
}