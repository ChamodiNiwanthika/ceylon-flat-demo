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
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        Flat Information
                    </div>
                    <div class="card-body">
                        <p><strong>Flat Number:</strong> {{ $flat->flat_no }}</p>
                        <p><strong>Flat Type:</strong> {{ $flat->type->type }}</p>
                        <p><strong>Description:</strong> {{ $flat->description }}</p>
                        <p><strong>Floor:</strong> {{ $flat->floor }}</p>
                        <p><strong>Number of Bedrooms:</strong> {{ $flat->no_of_bedroom }}</p>
                        <p><strong>Number of Bathrooms:</strong> {{ $flat->no_of_bathroom }}</p>
                        <p><strong>Monthly Rent:</strong> RS {{ $flat->monthly_rent }}</p>
                        <p><strong>Key Money:</strong> RS {{ $flat->key_money }}</p>
                        <p><strong>Contact Number:</strong> {{ $flat->contact_no }}</p>
                        <p><strong>Status:</strong> {{ $flat->status == 1 ? 'Available' : 'Leased' }}</p>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        Flat Images
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if ($flat->images->isNotEmpty())
                                @foreach ($flat->images as $image)
                                    <div class="col-md-3">
                                        <img src="{{ asset('storage/' . $image->image_url) }}" alt="Flat Image"
                                            class="img-fluid img-thumbnail">
                                    </div>
                                @endforeach
                            @else
                                <p>No images available for this flat.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
