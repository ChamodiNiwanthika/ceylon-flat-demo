<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\FlatType;
use Illuminate\Http\Request;

class GuestFlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Flat::with(['images', 'type'])->where('status', 1);

        if ($request->has('type') && $request->type) {
            $query->where('flat_type_id', $request->type);
        }

        if ($request->has('min_rent') && $request->min_rent) {
            $query->where('monthly_rent', '>=', $request->min_rent);
        }

        if ($request->has('max_rent') && $request->max_rent) {
            $query->where('monthly_rent', '<=', $request->max_rent);
        }

        $flats = $query->get();

        $flatTypes = FlatType::all();

        return view('guest_tenant.index', compact('flats', 'flatTypes'));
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
        $flat = Flat::with('images')->findOrFail($id);
        return view('guest_tenant.show', compact('flat'));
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
