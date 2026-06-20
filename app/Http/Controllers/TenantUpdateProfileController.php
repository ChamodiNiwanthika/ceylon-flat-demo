<?php

namespace App\Http\Controllers;

use App\Http\Requests\TenantUpdateProfile;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class TenantUpdateProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        $data = User::with('tenant')->find($id);
        return view('tenant_update_profile.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TenantUpdateProfile $request, string $id)
    {
        try {
            $user = User::find($id);
            $user->name = $request->get('name');
            $user->save();

            $tenant = Tenant::where('user_id', $user->id)->first();

            $tenant->address = $request->get('address');
            $tenant->contact_number = $request->get('contact_number');
            $tenant->save();

            return redirect()->back()->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
