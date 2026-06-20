@extends('layouts.app')

@section('content')
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">

                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card-tools mb-3" style="display: flex; justify-content: flex-end;">
                    <a href="#" class="btn btn-sm btn-tool" id="download">
                        <i class="fas fa-download"></i>
                    </a>


                </div>
                <div class="card">
                    <div class="card-header d-flex">

                        <div class="image-section">
                            <img src="{{ asset('assets/imgs/logo.jpeg') }}" alt="Logo"
                                style="width: 130px; opacity: .8;">
                        </div>


                        <div class="mt-4">
                            <h3 class="card-title mb-2 fw-bold" style="font-size: 28px;">
                                Lease Agreement Details
                            </h3>
                            <br>
                            <h3 class="card-title mb-2 fw-bold" style="font-size: 20px;">
                                Address: No. 12, Galle Road, Colombo 03, Sri Lanka, 02300
                            </h3>
                            <br>
                            <h3 class="card-title mb-2 fw-bold" style="font-size: 20px;">
                                Email: <a href="mailto:info@example.com">info@example.com</a>
                            </h3>

                        </div>
                    </div>

                    <div class="card-body">
                        <p><strong>Tenant Name:</strong> {{ $lease->user->name }}</p>
                        <p><strong>Flat Number:</strong> {{ $lease->flat->flat_no }}</p>
                        <p><strong>Lease Start Date:</strong> {{ $lease->expected_lease_date }}</p>
                        <p><strong>Lease End Date:</strong> {{ $lease->expected_lease_end_date }}</p>
                        <p><strong>Key Money:</strong> {{ $lease->flat->key_money }}</p>
                        <p><strong>Monthly Rent:</strong> {{ $lease->flat->monthly_rent }}</p>
                        <hr>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="vertical-align: top;">
                                    <p><strong>Reference 1:</strong></p>
                                    <p><strong>Name:</strong> {{ $lease->reference_one_name }}</p>
                                    <p><strong>Contact Number:</strong> {{ $lease->reference_one_contact }}</p>
                                </td>
                                <td style="vertical-align: top;">
                                    <p><strong>Reference 2:</strong></p>
                                    <p><strong>Name:</strong> {{ $lease->reference_two_name }}</p>
                                    <p><strong>Contact Number:</strong> {{ $lease->reference_two_contact }}</p>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="card-footer bg-primary">
                    </div>


                </div>
            </div>
        </section>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById('download').addEventListener('click', function() {
            const element = document.querySelector('.card');

            html2pdf()
                .from(element)
                .save('lease-agreement.pdf');
        });
    </script>
@endsection
