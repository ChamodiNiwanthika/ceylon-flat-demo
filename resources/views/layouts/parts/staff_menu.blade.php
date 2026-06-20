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
                        <a href="{{ route('staffdashboard.index') }}"
                            class="nav-link {{ Request::routeIs('staffdashboard.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>
                                Dashboard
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
                        <a href="{{ route('feedback_admin.index') }}"
                            class="nav-link {{ Request::routeIs('feedback_admin.index') ? 'active' : '' }}">
                            <i class="fab fa-diaspora"></i>
                            <p>
                                feedback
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
