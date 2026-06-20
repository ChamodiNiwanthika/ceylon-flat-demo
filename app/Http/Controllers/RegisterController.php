<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterStoreRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{

    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterStoreRequest $request)
    {
        try {

            $user = new User();
            $user->name = $request->get('name');
            $user->email = $request->get('email');
            $user->user_role_id = 3;
            $user->password = Hash::make($request->get('password'));
            $user->is_active = 1;

            $user->save();

            $customer = new Tenant();
            $customer->contact_number = $request->get('contact_number');
            $customer->nic = $request->get('address');
            $customer->nic_copy = Storage::disk('public')->putFile('nic_copy', $request->file('nic_copy'));
            $customer->address = $request->get('address');
            $customer->user_id = $user->id;
            $customer->save();

            return redirect()->route('login')->with('success_msg', 'Registered Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
