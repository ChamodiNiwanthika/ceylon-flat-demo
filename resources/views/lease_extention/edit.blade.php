@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Lease Extention Application</h1>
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
                                <h3 class="card-title">Apply Lease Extention</h3>
                            </div>

                            <form action="{{ route('lease_extention.update', $leaseFlat->lease_application_id) }}"
                                method="post" id="newuserform" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <div class="card-body">
                                    <div class="row">
                                        <input type="hidden" name="expected_lease_date"
                                            value="{{ $leaseFlat->expected_lease_date }}">

                                        <input type="hidden" name="flat_id" value="{{ $flat_id }}">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="expected_lease_end_date">Expected Lease End Date</label>
                                                <input type="date" name="expected_lease_end_date" class="form-control"
                                                    id="expected_lease_end_date"
                                                    value="{{ old('expected_lease_end_date', $leaseFlat->expected_lease_end_date ?? '') }}">
                                                @error('expected_lease_end_date')
                                                    <small class="text-danger">{{ $message }}</small>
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
