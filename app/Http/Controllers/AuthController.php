<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $login = $request->login;

        $admin = Admin::where('admin_id',$login)->orWhere('email',$login)->first();

        if(
            $admin && Hash::check($request->password,$admin->password)
        )

        {
            session([
                'user_id' => $admin->admin_id,
                'user_name' => $admin->full_name,
                'role' => 'admin'
            ]);

            return redirect('/dashboard');
        }

        $staff = Staff::where('staff_id',$login)->orWhere('email',$login)->first();

        if($staff)
        {
            if($staff->account_status == 'Deactivated')
            {
                return back()
                    ->withErrors(['login' => 'Account has been deactivated.']);
            }

            if(Hash::check($request->password,$staff->password)
            )

            {
                session([
                    'user_id' => $staff->staff_id,
                    'user_name' => $staff->full_name,
                    'role' => 'staff'
                ]);

                return redirect()->route('staff.dashboard');
            }
        }

        return back()
            ->withErrors(['login' => 'Invalid login credentials.']);
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}