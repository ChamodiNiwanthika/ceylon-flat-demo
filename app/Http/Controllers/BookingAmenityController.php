<?php

namespace App\Http\Controllers;

use App\Http\Requests\AmenityBookingRequest;
use App\Models\Amenity;
use App\Models\AmenityBooking;
use App\Models\AmenityBookingType;
use Illuminate\Support\Facades\Auth;

class BookingAmenityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->user_role_id == 3) {
            $listdata = AmenityBooking::with(['amenityBookingType', 'amenity'])->where('user_id', auth()->id())
                ->get();
        } elseif (auth()->user()->user_role_id == 1) {
            $listdata = AmenityBooking::with(['amenityBookingType', 'amenity'])
                ->get();
        }
        return view('amenity_booking.index', compact('listdata'));
    }

    private function generateTimeSlots()
    {
        $startTimes = [];
        $endTimes = [];
        $startTime = strtotime('00:00');
        $endTime = strtotime('23:00');

        while ($startTime <= $endTime) {
            $startTimes[] = date('H:i', $startTime);
            $endTimes[] = date('H:i', strtotime('+1 hour', $startTime));
            $startTime = strtotime('+1 hour', $startTime);
        }

        return [
            'startTimes' => $startTimes,
            'endTimes' => $endTimes,
        ];
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $timeSlots = $this->generateTimeSlots();
        $startTimes = $timeSlots['startTimes'];
        $endTimes = $timeSlots['endTimes'];
        $aminityType = AmenityBookingType::get();
        $aminity = Amenity::where('status', 1)->get();
        return view('amenity_booking.create', compact('aminityType', 'aminity', 'startTimes', 'endTimes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AmenityBookingRequest $request)
    {
        $amenityId = $request->get('amenity_id');
        $date = $request->get('date');
        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');
        $bookingTypeId = $request->get('amenity_booking_type_id');


        $type2BookingExists = AmenityBooking::where('amenity_id', $amenityId)
            ->where('date', $date)
            ->where('amenity_booking_type_id', 2)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($type2BookingExists) {

            return redirect()->back()->with(['error_msg' => 'This time slot has been fully booked and cannot accept any more bookings.']);
        }


        $bookingCount = AmenityBooking::where('amenity_id', $amenityId)
            ->where('date', $date)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->count();

        if ($bookingTypeId == 1 && $bookingCount >= 2) {

            return redirect()->back()->with(['error_msg' => 'The maximum number of bookings for this time slot has been reached.']);
        } elseif ($bookingTypeId == 2 && $bookingCount >= 1) {

            return redirect()->back()->with(['error_msg' => 'This time slot has been booked.']);
        }

        $amenity = new AmenityBooking();
        $amenity->amenity_booking_type_id = $request->get('amenity_booking_type_id');
        $amenity->start_time = $request->get('start_time');
        $amenity->end_time = $request->get('end_time');
        $amenity->amenity_id = $request->get('amenity_id');
        $amenity->date = $request->get('date');
        $amenity->status = 1;
        $amenity->user_id = Auth::user()->id;
        $amenity->save();

        return redirect()->route('amenity_booking.index')->with('success_msg', 'Booking created successfully.');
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
        $timeSlots = $this->generateTimeSlots();
        $startTimes = $timeSlots['startTimes'];
        $endTimes = $timeSlots['endTimes'];
        $aminityType = AmenityBookingType::get();
        $aminity = Amenity::where('status', 1)->get();

        $data = AmenityBooking::find($id);

        return view('amenity_booking.edit', compact('data', 'aminityType', 'aminity', 'startTimes', 'endTimes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AmenityBookingRequest $request, string $id)
    {
        $amenityId = $request->get('amenity_id');
        $date = $request->get('date');
        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');
        $bookingTypeId = $request->get('amenity_booking_type_id');


        $type2BookingExists = AmenityBooking::where('amenity_id', $amenityId)
            ->where('date', $date)
            ->where('amenity_booking_type_id', 2)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($type2BookingExists) {

            return redirect()->back()->with(['error_msg' => 'This time slot has been fully booked and cannot accept any more bookings.']);
        }


        $bookingCount = AmenityBooking::where('amenity_id', $amenityId)
            ->where('date', $date)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->count();

        if ($bookingTypeId == 1 && $bookingCount >= 2) {

            return redirect()->back()->with(['error_msg' => 'The maximum number of bookings for this time slot has been reached.']);
        } elseif ($bookingTypeId == 2 && $bookingCount >= 1) {

            return redirect()->back()->with(['error_msg' => 'This time slot has been booked.']);
        }

        $amenity = AmenityBooking::findOrFail($id);
        $amenity->amenity_booking_type_id = $request->get('amenity_booking_type_id');
        $amenity->start_time = $request->get('start_time');
        $amenity->end_time = $request->get('end_time');
        $amenity->amenity_id = $request->get('amenity_id');
        $amenity->date = $request->get('date');
        $amenity->status = 1;
        $amenity->user_id = Auth::user()->id;
        $amenity->save();

        return redirect()->route('amenity_booking.index')->with('success_msg', 'Booking created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $amenity = AmenityBooking::findOrFail($id);
        $amenity->delete();

        return redirect()->route('amenity_booking.index')->with('success_msg', 'Deleted Successfully');
    }
}
