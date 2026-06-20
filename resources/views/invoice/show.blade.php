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
                <div class="card-body">
                    <div class="card">
                        <div class="card-header d-flex">

                            <div class="image-section">
                                <img src="{{ asset('assets/imgs/logo.jpeg') }}" alt="Logo"
                                    style="width: 130px; opacity: .8;">
                            </div>


                            <div class="mt-4">
                                <h3 class="card-title mb-2 fw-bold" style="font-size: 28px;">
                                    Invoice Details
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
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th scope="row">Date</th>
                                        <td>{{ $lease->created_at->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Tenant Name</th>
                                        <td>{{ $lease->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Flat Number</th>
                                        <td>{{ $lease->flat->flat_no }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Amount</th>
                                        <td>{{ number_format($lease->amount, 2) }} /=</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Payment Type</th>
                                        <td>{{ $lease->payment_type->type }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div style="display: flex; justify-content: flex-end;">
                                <img src="{{ asset('assets/imgs/payed.png') }}" alt="PAY"
                                    style="width: 130px; opacity: .8;">
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <p><strong>Thank you for your payment!</strong></p>
                        </div>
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
                .save('invoice_{{ $lease->created_at->format('d_F_Y') }}.pdf');

        });
    </script>
@endsection
