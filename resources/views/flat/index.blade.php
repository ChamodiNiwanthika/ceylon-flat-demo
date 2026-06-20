@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Flat Details</h1>
                    </div>
                </div>

                <div class="text-right">
                    <a href="{{ route('flat.create') }}" class="btn btn-info">
                        Create New Flat
                    </a>
                </div>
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
                                            <th>Flat No</th>
                                            <th>Floor</th>
                                            <th>Contact No</th>
                                            <th>Monthly Rent</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Show</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($listdata as $data)
                                            <tr>
                                                <td>{{ $data->flat_no }}</td>
                                                <td>{{ $data->floor }}</td>
                                                <td>{{ $data->contact_no }}</td>
                                                <td>{{ $data->monthly_rent }}</td>
                                                <td>
                                                    @if ($data->status == 1)
                                                        <span class="badge bg-success">Available</span>
                                                    @elseif ($data->status == 2)
                                                        <span class="badge bg-danger">Leased</span>
                                                    @endif
                                                </td>
                                                <td class="center-icons">
                                                    <a href="{{ route('flat.edit', $data->flat_id) }}" title="edit">
                                                        <i class="fas fas fa-edit"></i>
                                                    </a>
                                                </td>
                                                <td class="center-icons">
                                                    <a href="{{ route('flat.show', $data->flat_id) }}" title="show">
                                                        <i class="fas fas fa-eye"></i>
                                                    </a>
                                                </td>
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
