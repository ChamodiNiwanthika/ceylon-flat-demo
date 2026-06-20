<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\LeaseApplication;
use Illuminate\Http\Request;

class LeaseFlatAdminontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listdata = LeaseApplication::with('user')->get();
        return view('lease_admin_flat.index', compact('listdata'));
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
    public function edit(Request $request, $lease_application_id)
    {

        $flat_id = $request->query('flat_id');
        $leaseFlat = LeaseApplication::findOrFail($lease_application_id);
        return view('lease_admin_flat.edit', compact('leaseFlat', 'flat_id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $flatLease = LeaseApplication::findOrFail($id);
            $flatLease->status = $request->get('status');
            $flatLease->save();

            if ($flatLease->status == 3 || $flatLease->status == 4) {
                $flat = Flat::findOrFail($flatLease->flat_id);
                $flat->status = 1;
                $flat->save();
            }

            return redirect()->route('lease_admin_flat.index')->with('success_msg', 'Created Successfully');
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
