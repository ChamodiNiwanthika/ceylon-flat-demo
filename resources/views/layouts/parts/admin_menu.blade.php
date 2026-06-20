@if (auth()->user()->is_active == 1)
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <h1 class="brand-link">
            <img src="{{ asset('assets/imgs/logo1.jpeg') }}" class="brand-image w-10" style="opacity: .8">
            <span class="brand-text font-weight">Ceylon Flat System</span>
        </h1>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('admindashboard.index') }}"
                            class="nav-link {{ Request::routeIs('admindashboard.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.index') }}"
                            class="nav-link {{ Request::routeIs('admin.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Admin & Staff Details
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('tenant_details.index') }}"
                            class="nav-link {{ Request::routeIs('tenant_details.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-person"></i>
                            <p>
                                Tenant Details
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin_maintenance_request.index') }}"
                            class="nav-link {{ Request::routeIs('admin_maintenance_request.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>
                                Maintenance Request
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('flat.index') }}"
                            class="nav-link {{ Request::routeIs('flat.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-city"></i>
                            <p>
                                Flat
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('lease_admin_flat.index') }}"
                            class="nav-link {{ Request::routeIs('lease_admin_flat.*') ? 'active' : '' }}">
                            <i class="	fab fa-atlassian"></i>
                            <p>
                                Lease Application
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('lease_payment.index') }}"
                            class="nav-link {{ Request::routeIs('lease_payment.index') ? 'active' : '' }}">
                            <i class="fab fa-amazon-pay"></i>
                            <p>
                                Payment
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('lease_payment.status') }}"
                            class="nav-link {{ Request::routeIs('lease_payment.status') ? 'active' : '' }}">
                            <i class="fab fa-cc-apple-pay"></i>
                            <p>Check Payment</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('amenity.index') }}"
                            class="nav-link {{ Request::routeIs('amenity.*') ? 'active' : '' }}">
                            <i class="fab fa-adn"></i>
                            <p>
                                Aminity Details
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('amenity_booking.index') }}"
                            class="nav-link {{ Request::routeIs('amenity_booking.*') ? 'active' : '' }}">
                            <i class="fab fa-acquisitions-incorporated"></i>
                            <p>
                                Aminity Booking Details
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('advertisement.index') }}"
                            class="nav-link {{ Request::routeIs('advertisement.*') ? 'active' : '' }}">
                            <i class="fas fa-ad"></i>
                            <p>
                                Advertisement Details
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('feedback_admin.index') }}"
                            class="nav-link {{ Request::routeIs('feedback_admin.index') ? 'active' : '' }}">
                            <i class="fab fa-diaspora"></i>
                            <p>
                                feedback
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ Request::routeIs('annual_income.*') || Request::routeIs('treatment_popularity.*') || Request::routeIs('annual_tenant.*') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-envira"></i>
                            <p>
                                Report
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('annual_tenant.index') }}"
                                    class="nav-link {{ Request::routeIs('annual_tenant.index') ? 'active' : '' }}">
                                    <p>Annual Tenant</p>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('annual_income.index') }}"
                                    class="nav-link {{ Request::routeIs('annual_income.index') ? 'active' : '' }}">
                                    <p>Annual Income</p>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('feedbaack_rating.index') }}"
                                    class="nav-link {{ Request::routeIs('feedbaack_rating.index') ? 'active' : '' }}">
                                    <p>Feedbaack Rating</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin_chat.index') }}"
                            class="nav-link {{ Request::routeIs('admin_chat.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-comments"></i>
                            <p>
                                Chat
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('change_password.edit', ['change_password' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('change_password.*') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-500px"></i>
                            <p>
                                Change Password
                            </p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>
@endif
