<?php

namespace App\Http\Controllers;

use App\Http\Requests\FlatCreateRequest;
use App\Http\Requests\FlatUpdateRequest;
use App\Models\Flat;
use App\Models\FlatImage;
use App\Models\FlatType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flat = (new Flat())->getTable();
        $listdata = DB::table($flat, 'flat')
            ->get();
        return view('flat.index', compact('listdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $flatType = FlatType::get();
        return view('flat.create', compact('flatType'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FlatCreateRequest $request)
    {
        try {
            $flat = new Flat();
            $flat->flat_no = $request->get('flat_no');
            $flat->description = $request->get('description');
            $flat->floor = $request->get('floor');
            $flat->no_of_bedroom = $request->get('no_of_bedroom');
            $flat->no_of_bathroom = $request->get('no_of_bathroom');
            $flat->monthly_rent = $request->get('monthly_rent');
            $flat->key_money = $request->get('key_money');
            $flat->contact_no = $request->get('contact_no');
            $flat->flat_type_id = $request->get('flat_type_id');
            $flat->status = 1;
            $flat->user_id = Auth::user()->id;
            $flat->save();

            $files = $request->file('flat_images');

            if (!empty($files)) {
                foreach ($files as $file) {
                    $flat_images = new FlatImage();
                    $flat_images->flat_id = $flat->flat_id;
                    $flat_images->image_url = Storage::disk("public")->putFile('falts/' . $flat->flat_id, $file);
                    $flat_images->save();
                }
            }

            return redirect()->route('flat.index')->with('success_msg', 'Created Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $flat = Flat::with('images')->findOrFail($id);
        return view('flat.show', compact('flat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $flat = Flat::with('images')->findOrFail($id);
        $flatTypes = FlatType::all();
        return view('flat.edit', compact('flat', 'flatTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FlatUpdateRequest $request, string $id)
    {
        try {
            $flat = Flat::findOrFail($id);

            $flat->flat_no = $request->get('flat_no');
            $flat->description = $request->get('description');
            $flat->floor = $request->get('floor');
            $flat->no_of_bedroom = $request->get('no_of_bedroom');
            $flat->no_of_bathroom = $request->get('no_of_bathroom');
            $flat->monthly_rent = $request->get('monthly_rent');
            $flat->key_money = $request->get('key_money');
            $flat->contact_no = $request->get('contact_no');
            $flat->status = $request->get('status');
            $flat->flat_type_id = $request->get('flat_type_id');
            $flat->save();

            if ($request->hasFile('flat_images')) {

                $existingImages = FlatImage::where('flat_id', $flat->flat_id)->get();
                foreach ($existingImages as $image) {
                    Storage::disk('public')->delete($image->image_url);
                    $image->delete();
                }

                $files = $request->file('flat_images');
                foreach ($files as $file) {
                    $flatImage = new FlatImage();
                    $flatImage->flat_id = $flat->flat_id;

                    $flatImage->image_url = Storage::disk('public')->putFile('flats/' . $flat->flat_id, $file);
                    $flatImage->save();
                }
            }

            return redirect()->route('flat.index')->with('success_msg', 'Updated Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error_msg', 'Something went wrong!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $flat = Flat::findOrFail($id);

        foreach ($flat->images as $image) {
            Storage::disk('public')->delete($image->image_url);
            $image->delete();
        }

        $flat->delete();

        return redirect()->route('flat.index')->with('success_msg', 'Deleted Successfully');
    }
}
