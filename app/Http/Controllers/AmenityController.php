<?php

namespace App\Http\Controllers;

use App\Http\Requests\AmenityStoreRequest;
use App\Http\Requests\AmenityUpdateRequest;
use App\Models\Amenity;
use Illuminate\Support\Facades\Auth;

class AmenityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listdata = Amenity::get();
        return view('amenity.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('amenity.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AmenityStoreRequest $request)
    {
        try {
            $amenity = new Amenity();
            $amenity->name = $request->get('name');
            $amenity->description = $request->get('description');
            $amenity->status = 1;
            $amenity->user_id = Auth::user()->id;
            $amenity->save();

            return redirect()->route('amenity.index')->with('success_msg', 'Created Successfully');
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
        $data = Amenity::find($id);
        return view('amenity.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AmenityUpdateRequest $request, string $id)
    {
        try {
            $amenity = Amenity::findOrFail($id);

            $amenity->name = $request->get('name');
            $amenity->description = $request->get('description');
            $amenity->status = $request->get('status');
            $amenity->save();

            return redirect()->route('amenity.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $amenity = Amenity::findOrFail($id);

        $amenity->delete();

        return redirect()->route('amenity.index')->with('success_msg', 'Deleted Successfully');
    }
}
