<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminStoreRequest;
use App\Http\Requests\AdminUpdateRequest;
use App\Mail\AdminPasswordEmail;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CreateAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listdata = User::with('role')
            ->where('user_role_id', '!=', 3)
            ->get();

        return view('admin.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user_roles = UserRole::whereIn('user_role_id', [1, 2])->get();
        return view('admin.create', compact('user_roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminStoreRequest $request)
    {
        try {

            $system_generated_pw = Str::random(8);

            $user = new User();
            $user->name = $request->get('name');
            $user->email = $request->get('email');
            $user->user_role_id = $request->get('user_role');

            $user->password = Hash::make($system_generated_pw);
            $user->is_active = 1;
            $user->save();

            Mail::to($user->email)->send(new AdminPasswordEmail($user->name, $user->email, $system_generated_pw));

            return redirect()->route('admin.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $user_id)
    {
        $data = User::with('role')
            ->where('id', $user_id)
            ->first();

        return view('admin.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminUpdateRequest $request, string $id)
    {
        try {

            $user = User::find($id);
            $user->is_active = $request->get('status');
            $user->save();

            return redirect()->route('admin.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

            $user = User::find($id);
            $user->delete();

            return redirect()->route('admin.index')->with('success_msg', 'Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }
}
