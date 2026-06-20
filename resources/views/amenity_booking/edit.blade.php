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
                        <div class="row justify-content-end mb-3">
                            <form
                                action="{{ route('amenity_booking.destroy', ['amenity_booking' => $data->amenity_booking_id]) }}"
                                method="post" id="deleteUserForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" id="deleteUserBtn" class="align btn btn-danger">Delete Amenity
                                    Booking
                                </button>
                            </form>
                        </div>
                        <div class="card card-success">

                            <div class="card-header">
                                <h3 class="card-title">Manage Details</h3>
                            </div>

                            <form
                                action="{{ route('amenity_booking.update', ['amenity_booking' => $data->amenity_booking_id]) }}"
                                method="post">
                                @csrf
                                @method('PUT')
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control" id="date"
                                                    value="{{ old('date', $data->date) }}">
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
                                                        <option value="{{ $item->amenity_id }}"
                                                            {{ old('amenity_id', $data->amenity_id) == $item->amenity_id ? 'selected' : '' }}>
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
                                                        <option value="{{ $item->amenity_booking_type_id }}"
                                                            {{ old('amenity_booking_type_id', $data->amenity_booking_type_id) == $item->amenity_booking_type_id ? 'selected' : '' }}>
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
                                                            {{ old('start_time', $data->start_time) == $time ? 'selected' : '' }}>
                                                            {{ $time }}
                                                        </option>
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
                                                            {{ old('end_time', $data->end_time) == $time ? 'selected' : '' }}>
                                                            {{ $time }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('end_time')
                                                    <small class="text-danger"> {{ $message }} </small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer row justify-content-end mb-3 margin">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('deleteUserBtn').addEventListener('click', function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: 'Once deleted, you will not be able to recover!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {

                    document.getElementById('deleteUserForm').submit();
                }
            });
        });
    </script>
@endsection
