@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Amenity Booking Details</h1>
                    </div>

                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-success">

                            <div class="card-header">
                                <h3 class="card-title">Create New Amenity Booking</h3>
                            </div>

                            <form action="{{ route('amenity_booking.store') }}" method="post" id="newuserform">
                                @csrf
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control" id="date"
                                                    value="{{ old('date') }}">
                                                @error('date')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Amenity</label>
                                                <select name="amenity_id" id="amenity_id" class="form-control">

                                                    <option value="">Select</option>
                                                    @foreach ($aminity as $item)
                                                        <option
                                                            {{ old('amenity_id') == $item->amenity_id ? 'selected' : '' }}
                                                            value="{{ $item->amenity_id }}">
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('amenity_id')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Amenity Type</label>
                                                <select name="amenity_booking_type_id" id="amenity_booking_type_id"
                                                    class="form-control">

                                                    <option value="">Select</option>
                                                    @foreach ($aminityType as $item)
                                                        <option
                                                            {{ old('amenity_booking_type_id') == $item->amenity_booking_type_id ? 'selected' : '' }}
                                                            value="{{ $item->amenity_booking_type_id }}">
                                                            {{ $item->amenity_booking_type }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('amenity_booking_type_id')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="start_time">Start Time</label>
                                                <select name="start_time" id="start_time" class="form-control">
                                                    <option value="">Select</option>
                                                    @foreach ($startTimes as $time)
                                                        <option value="{{ $time }}"
                                                            {{ old('start_time') == $time ? 'selected' : '' }}>
                                                            {{ $time }}</option>
                                                    @endforeach
                                                </select>
                                                @error('start_time')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="end_time">End Time</label>
                                                <select name="end_time" id="end_time" class="form-control">
                                                    <option value="">Select</option>
                                                    @foreach ($endTimes as $time)
                                                        <option value="{{ $time }}"
                                                            {{ old('end_time') == $time ? 'selected' : '' }}>
                                                            {{ $time }}</option>
                                                    @endforeach
                                                </select>
                                                @error('end_time')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>


                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-dark">Submit</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
