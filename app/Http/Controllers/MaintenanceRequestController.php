<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceRequest;
use App\Models\LeaseApplication;
use App\Models\Maintenance;
use App\Models\MaintenanceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listdata = Maintenance::with('maintenanceType')->where('tenant_id', auth()->id())->get();
        return view('maintenance_request.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tenantId = auth()->user()->id;
        $flatId = LeaseApplication::where('tenant_id', $tenantId)
            ->where('status', 2)
            ->value('flat_id');

        $maintenanceType = MaintenanceType::get();
        return view('maintenance_request.create', compact('maintenanceType', 'flatId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaintenanceRequest $request)
    {
        try {

            $maintenance = new Maintenance();
            $maintenance->flat_no = $request->get('flat_no');
            $maintenance->description = $request->get('description');
            $maintenance->maintenance_type_id = $request->get('maintenance_type');
            $maintenance->status = 1;
            $maintenance->tenant_id = Auth::user()->id;
            $maintenance->save();

            return redirect()->route('maintenance_request.index')->with('success_msg', 'Created Successfully');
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
    public function edit(string $id)
    {
        $maintenanceRequest = Maintenance::with('maintenanceType')->find($id);
        $maintenanceType = MaintenanceType::all();

        return view('maintenance_request.edit', compact('maintenanceRequest', 'maintenanceType'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(MaintenanceRequest $request, string $id)
    {
        try {

            $maintenance = Maintenance::findOrFail($id);

            $maintenance->flat_no = $request->get('flat_no');
            $maintenance->description = $request->get('description');
            $maintenance->maintenance_type_id = $request->get('maintenance_type');
            $maintenance->save();

            return redirect()->route('maintenance_request.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $maintenance->delete();

        return redirect()->route('maintenance_request.index')->with('success_msg', 'Deleted Successfully');
    }
}
