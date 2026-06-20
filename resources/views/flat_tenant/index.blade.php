@extends('layouts.app')

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Flats</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div class="row mb-4">
                    <div class="col-12">
                        <form method="GET" action="{{ route('flat_tenant.index') }}">
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="type">Flat Type</label>
                                        <select name="type" id="type" class="form-control">
                                            <option value="">All Types</option>
                                            @foreach ($flatTypes as $type)
                                                <option value="{{ $type->flat_type_id }}"
                                                    {{ request('type') == $type->flat_type_id ? 'selected' : '' }}>
                                                    {{ $type->type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="min_rent">Min Rent (RS)</label>
                                        <input type="number" name="min_rent" id="min_rent" class="form-control"
                                            value="{{ request('min_rent') }}" placeholder="2000">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="max_rent">Max Rent (RS)</label>
                                        <input type="number" name="max_rent" id="max_rent" class="form-control"
                                            value="{{ request('max_rent') }}" placeholder="50000">
                                    </div>
                                </div>

                                <div class="col-12 text-right">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ route('flat_tenant.index') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="row">
                    @if ($flats->isEmpty())
                        <div class="col-12">
                            <div class="alert alert-success text-center" role="alert">
                                No available flats at the moment. Please check back later.
                            </div>
                        </div>
                    @else
                        @foreach ($flats as $flat)
                            <div class="col-md-4 mb-4">
                                <div class="card">

                                    <div class="card-body">
                                        <span class="badge badge-warning">{{ $flat->type->type }}</span>
                                        <div id="carouselExample{{ $flat->flat_id }}" class="carousel slide mb-3"
                                            data-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach ($flat->images as $key => $item)
                                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                        <div class="d-flex justify-content-center align-items-center">
                                                            <img class="img-fluid"
                                                                src="{{ asset('storage/' . $item->image_url) }}"
                                                                style="height: 300px; width: auto;">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <a class="carousel-control-prev" href="#carouselExample{{ $flat->flat_id }}"
                                                role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>

                                            <a class="carousel-control-next" href="#carouselExample{{ $flat->flat_id }}"
                                                role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </div>

                                        <p class="card-text"><strong>Flat No:</strong> {{ $flat->flat_no }}</p>

                                        <p class="card-text"><strong>Bedrooms:</strong> {{ $flat->no_of_bedroom }}</p>
                                        <p class="card-text"><strong>Bathrooms:</strong> {{ $flat->no_of_bathroom }}</p>
                                        <p class="card-text"><strong>Monthly Rent:</strong> RS {{ $flat->monthly_rent }}
                                        </p>
                                    </div>

                                    <div class="card-footer">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <a href="{{ route('flat_tenant.show', $flat->flat_id) }}"
                                                    class="btn btn-info">
                                                    Details</a>
                                            </div>

                                            <div>
                                                <a href="{{ route('lease_flat.create', ['flat_id' => $flat->flat_id]) }}"
                                                    class="btn btn-primary">
                                                    Apply for Lease
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </section>
    </div>
@endsection
