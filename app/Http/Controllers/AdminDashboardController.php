<?php

namespace App\Http\Controllers;

use App\Models\AmenityBooking;
use App\Models\Chat;
use App\Models\Flat;
use App\Models\LeaseApplication;
use App\Models\Maintenance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $adminCount = User::where('user_role_id', 1)->where('is_active', 1)->count();
        $staffCount = User::where('user_role_id', 2)->where('is_active', 1)->count();
        $tenantCount = User::where('user_role_id', 3)->where('is_active', 1)->count();
        $avilabaleFlatCount = Flat::where('status', 1)->count();
        $leaseFlatCount = Flat::where('status', 2)->count();
        $maintenanceCount = Maintenance::where('status', 1)->count();
        $chatCount = Chat::where('admin_read', 1)->count();
        $pandingLeaseCount = LeaseApplication::where('status', 1)->count();

        $today = Carbon::today();
        $bookingCount = AmenityBooking::where('date', '>', $today)->count();


        return view('admindashboard.index', compact(
            'staffCount',
            'adminCount',
            'tenantCount',
            'avilabaleFlatCount',
            'leaseFlatCount',
            'maintenanceCount',
            'chatCount',
            'pandingLeaseCount',
            'bookingCount',
        ));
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
