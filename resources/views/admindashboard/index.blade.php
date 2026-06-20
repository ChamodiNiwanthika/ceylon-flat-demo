@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-female"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Maintenance Staff</span>
                                <span class="info-box-number">
                                    {{ $staffCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-atom"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">System Admin</span>
                                <span class="info-box-number">
                                    {{ $adminCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Tenant</span>
                                <span class="info-box-number">
                                    {{ $tenantCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-city"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Avilabale Flat</span>
                                <span class="info-box-number">
                                    {{ $avilabaleFlatCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-city"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Leased Flat </span>
                                <span class="info-box-number">
                                    {{ $leaseFlatCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-cogsfas fa-cogs"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Pending Maintenance Request</span>
                                <span class="info-box-number">
                                    {{ $maintenanceCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-envelope"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Unread Chat</span>
                                <span class="info-box-number">
                                    {{ $chatCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-dna"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Panding Lease Application Count</span>
                                <span class="info-box-number">
                                    {{ $pandingLeaseCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="far fa-calendar-alt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Pending Aminity Booking</span>
                                <span class="info-box-number">
                                    {{ $bookingCount }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
