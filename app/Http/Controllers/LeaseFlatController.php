<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaseCreateRequest;
use App\Http\Requests\LeaseUpdateRequest;
use App\Models\Flat;
use App\Models\LeaseApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LeaseFlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listdata = LeaseApplication::with('user')
            ->where('tenant_id', auth()->id())
            ->get();
        return view('lease_flat.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        $flat_id = $request->query('flat_id');

        return view('lease_flat.create', compact('flat_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeaseCreateRequest $request)
    {
        try {
            $existingLease = LeaseApplication::where('tenant_id', Auth::user()->id)
                ->whereIn('status', [1, 2])
                ->first();

            if ($existingLease) {
                return redirect()->back()->with('error_msg', 'You have already applied for a lease.');
            }

            $flatLease = new LeaseApplication();
            $flatLease->flat_id = $request->get('flat_id');
            $flatLease->expected_lease_date = $request->get('expected_lease_date');
            $flatLease->expected_lease_end_date = $request->get('expected_lease_end_date');
            $flatLease->reference_one_name = $request->get('reference_one_name');
            $flatLease->reference_one_contact = $request->get('reference_one_contact');
            $flatLease->reference_two_name = $request->get('reference_two_name');
            $flatLease->reference_two_contact = $request->get('reference_two_contact');
            $flatLease->tenant_id = Auth::user()->id;
            $flatLease->status = 1;
            if ($request->hasFile('income_proof')) {
                $flatLease->income_proof = Storage::disk('public')->putFile('income_proof', $request->file('income_proof'));
            }
            $flatLease->save();

            $flat = Flat::findOrFail($flatLease->flat_id);
            $flat->status = 2;
            $flat->save();

            return redirect()->route('lease_flat.index')->with('success_msg', 'Created Successfully');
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
    public function edit(Request $request, $lease_application_id)
    {

        $flat_id = $request->query('flat_id');
        $leaseFlat = LeaseApplication::findOrFail($lease_application_id);
        return view('lease_flat.edit', compact('leaseFlat', 'flat_id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeaseUpdateRequest $request, string $id)
    {
        try {
            $flatLease = LeaseApplication::findOrFail($id);
            $flatLease->flat_id = $request->get('flat_id');
            $flatLease->expected_lease_date = $request->get('expected_lease_date');
            $flatLease->expected_lease_end_date = $request->get('expected_lease_end_date');
            $flatLease->reference_one_name = $request->get('reference_one_name');
            $flatLease->reference_one_contact = $request->get('reference_one_contact');
            $flatLease->reference_two_name = $request->get('reference_two_name');
            $flatLease->reference_two_contact = $request->get('reference_two_contact');
            $flatLease->tenant_id = Auth::user()->id;
            $flatLease->status = 1;
            if ($request->hasFile('income_proof')) {
                $flatLease->income_proof = Storage::disk('public')->putFile('income_proof', $request->file('income_proof'));
            }
            $flatLease->save();

            return redirect()->route('lease_flat.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $flat = LeaseApplication::findOrFail($id);
        $flat->delete();
        return redirect()->route('lease_flat.index')->with('success_msg', 'Deleted Successfully');
    }
}
