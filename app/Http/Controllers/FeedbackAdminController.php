<?php

namespace App\Http\Controllers;

use App\Models\FeedbackRating;
use Illuminate\Http\Request;

class FeedbackAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->user_role_id == 1) {
            $feedbacks = FeedbackRating::with([
                'maintenance' => function ($query) {
                    $query->with('maintenanceType');
                }

            ])->paginate(5);
        } else if (auth()->user()->user_role_id == 2) {
            $feedbacks = FeedbackRating::whereHas('maintenance', function ($query) {
                $query->where('staff_id', auth()->id());
            })
                ->with([
                    'maintenance' => function ($query) {
                        $query->with('maintenanceType');
                    }
                ])
                ->paginate(5);
        }

        return view('feedback.index', compact('feedbacks'));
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
