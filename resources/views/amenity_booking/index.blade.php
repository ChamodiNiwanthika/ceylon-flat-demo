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
                @if (auth()->user()->user_role_id == 3)
                    <div class="text-right">
                        <a href="{{ route('amenity_booking.create') }}" class="btn btn-info">
                            Create New Amenity Booking
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <table id="example2" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            @if (auth()->user()->user_role_id == 1)
                                                <th>Amenity</th>
                                                <th>Amenity Type</th>
                                            @endif
                                            @if (auth()->user()->user_role_id == 3)
                                                <th>Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($listdata as $data)
                                            <tr>
                                                <td>{{ $data->date }}</td>
                                                <td>{{ $data->start_time }}</td>
                                                <td>{{ $data->end_time }}</td>

                                                @if (auth()->user()->user_role_id == 1)
                                                    <td>{{ $data->amenity->name }}</td>
                                                    <td>{{ $data->amenityBookingType->amenity_booking_type }}</td>
                                                @endif

                                                @if (auth()->user()->user_role_id == 3)
                                                    <td class="center-icons">
                                                        @if ($data->date >= now()->toDateString())
                                                            <a href="{{ route('amenity_booking.edit', $data->amenity_booking_id) }}"
                                                                title="Edit">
                                                                <i class="fas fa-edit edit-icon"></i>
                                                            </a>
                                                        @else
                                                            <span class="badge badge-danger">Expired</span>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

    <script>
        $(function() {

            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
@endsection
