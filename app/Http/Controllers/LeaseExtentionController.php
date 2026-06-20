<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaseExtentionRequest;
use App\Models\LeaseApplication;
use Illuminate\Http\Request;

class LeaseExtentionController extends Controller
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
    public function edit(Request $request, $lease_application_id)
    {

        $flat_id = $request->query('flat_id');
        $leaseFlat = LeaseApplication::findOrFail($lease_application_id);
        return view('lease_extention.edit', compact('leaseFlat', 'flat_id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([
            'expected_lease_end_date' => [
                'required',
                'date',
                'after:expected_lease_date',
            ],
        ], [
            'expected_lease_end_date.after' => 'The expected lease end date must be after the start date.',
        ]);
        try {

            $flatLease = LeaseApplication::findOrFail($id);
            $flatLease->expected_lease_end_date = $request->get('expected_lease_end_date');
            $flatLease->save();

            return redirect()->route('lease_flat.index')->with('success_msg', 'Updated Successfully');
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
