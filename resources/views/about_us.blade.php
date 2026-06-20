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
            </div>
        </div>
    </section>

    <section class="content">

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-sm-6">

                    <div class="col-12">
                        <img src="{{ asset('assets/imgs/home1.jpg') }}" class="product-image">
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <h2>About Us</h2>
                    <p>
                        The Ceylon Flat Management System is a comprehensive and user-friendly solution designed to
                        streamline the management of residential flats and apartment complexes. Whether you are a
                        property owner, manager, or tenant, our system is tailored to meet your specific needs, offering
                        a seamless experience for everyone involved.
                    </p>

                    <h2> Our Mission</h2>
                    <p>
                        Our mission is to simplify the complexities of flat management by providing a platform that
                        integrates all essential features into one cohesive system. We aim to improve the efficiency of
                        property management, reduce administrative burdens, and enhance communication between all
                        parties.
                    </p>

                    <h2>Our Vision</h2>
                    <p>
                        We envision a future where flat management is effortless and transparent, allowing tenants to
                        focus on what matters most: enjoying their living spaces. By continuously innovating and
                        improving our system, we strive to set the standard for property management solutions in the
                        industry.
                    </p>
                </div>
            </div>
        </div>
        <div class="col text-right mb-3">
            <a href="{{ url()->previous() }}" class="btn btn-success btn-lg"> <i
                    class="nav-icon fas fa-angle-double-left"></i> Back</a>
        </div>
    </section>

    @include('layouts.guest_footer')
</body>

</html>
