<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Styles from stack -->
    @stack('styles')
</head>

<body>
    <section class="content-header" style="background-color: #f2f2f2;">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Welcome to Ceylon Flat Management System </h1>
                    <p>Experience effortless living.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <nav>
                        <a href="{{ route('home') }}" class="btn btn-warning">Home</a>
                        <a href="{{ route('register') }}" class="btn btn-info">Register</a>
                        <a href="{{ route('login') }}" class="btn btn-success">Login</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <section class="content mt-5">
            <div class="container-fluid">
                <div class="col text-right mb-3">
                    <a href="{{ url()->previous() }}" class="btn btn-dark btn-lg"> <i
                            class="nav-icon fas fa-angle-double-left"></i> Back</a>
                </div>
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
                        <p><strong>Monthly Rent:</strong> {{ $flat->monthly_rent }}</p>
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
</body>

</html>
