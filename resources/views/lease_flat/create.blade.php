@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Lease Application</h1>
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
                                <h3 class="card-title">Apply for Lease</h3>
                            </div>

                            <form action="{{ route('lease_flat.store') }}" method="post" id="newuserform"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <input type="hidden" name="flat_id" value="{{ $flat_id }}">

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="expected_lease_date">Expected Lease Date</label>
                                                <input type="date" name="expected_lease_date" class="form-control"
                                                    id="expected_lease_date" value="{{ old('expected_lease_date') }}">
                                                @error('expected_lease_date')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="expected_lease_end_date">Expected Lease End Date</label>
                                                <input type="date" name="expected_lease_end_date" class="form-control"
                                                    id="expected_lease_end_date"
                                                    value="{{ old('expected_lease_end_date') }}">
                                                @error('expected_lease_end_date')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="reference_one_name">Reference One Name</label>
                                                <input type="text" name="reference_one_name" class="form-control"
                                                    id="reference_one_name" value="{{ old('reference_one_name') }}">
                                                @error('reference_one_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="reference_one_contact">Reference One Contact</label>
                                                <input type="text" name="reference_one_contact" class="form-control"
                                                    id="reference_one_contact" value="{{ old('reference_one_contact') }}">
                                                @error('reference_one_contact')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="reference_two_name">Reference Two Name</label>
                                                <input type="text" name="reference_two_name" class="form-control"
                                                    id="reference_two_name" value="{{ old('reference_two_name') }}">
                                                @error('reference_two_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="reference_two_contact">Reference Two Contact</label>
                                                <input type="text" name="reference_two_contact" class="form-control"
                                                    id="reference_two_contact" value="{{ old('reference_two_contact') }}">
                                                @error('reference_two_contact')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="income_proof">Income Proof</label>
                                                <input type="file" name="income_proof" class="form-control"
                                                    id="income_proof">
                                                @error('income_proof')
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
