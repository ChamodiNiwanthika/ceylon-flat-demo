<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRatingRequest;
use App\Models\FeedbackRating;
use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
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
        $maintenance_id = request()->query('maintenance_id');
        return view('feedback.create', compact('maintenance_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FeedbackRatingRequest $request)
    {
        $feedback = new FeedbackRating();
        $feedback->rating = $request->rating;
        $feedback->date = Carbon::now();
        $feedback->comment = $request->comment;
        $feedback->user_id = Auth::user()->id;
        $feedback->maintenance_id = $request->maintenance_id;
        $feedback->save();

        $maintenance = Maintenance::find($feedback->maintenance_id);
        $maintenance->status = 4;
        $maintenance->save();

        return redirect()->route('maintenance_request.index')->with('success_msg', 'Thank you for your feedback!');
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
