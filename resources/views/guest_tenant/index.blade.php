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

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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

                <div class="row mb-4">
                    <div class="col-12">
                        <form method="GET" action="{{ route('guest_flat.index') }}">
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
                                    <a href="{{ route('guest_flat.index') }}" class="btn btn-secondary">Reset</a>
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
                                        <div id="carouselExample{{ $flat->flat_id }}" class="carousel slide  mb-3"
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

                                            <a class="carousel-control-prev"
                                                href="#carouselExample{{ $flat->flat_id }}" role="button"
                                                data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>

                                            <a class="carousel-control-next"
                                                href="#carouselExample{{ $flat->flat_id }}" role="button"
                                                data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </div>

                                        <p class="card-text"><strong>Flat No:</strong> {{ $flat->flat_no }}</p>
                                        <p class="card-text"><strong>Bedrooms:</strong> {{ $flat->no_of_bedroom }}</p>
                                        <p class="card-text"><strong>Bathrooms:</strong> {{ $flat->no_of_bathroom }}
                                        </p>
                                        <p class="card-text"><strong>Monthly Rent:</strong> RS
                                            {{ $flat->monthly_rent }}
                                        </p>
                                    </div>

                                    <div class="card-footer">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <a href="{{ route('guest_flat.show', $flat->flat_id) }}"
                                                    class="btn btn-info">
                                                    Details</a>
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

</body>

</html>
