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
                        <a href="{{ route('advertisement_view.index') }}"
                            class="nav-link {{ Request::routeIs('advertisement_view.*') ? 'active' : '' }}">
                            <i class="fas fa-ad"></i>
                            <p>
                                Advertisements
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('flat_tenant.index') }}"
                            class="nav-link {{ Request::routeIs('flat_tenant.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-city"></i>
                            <p>
                                Flat
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('lease_flat.index') }}"
                            class="nav-link {{ Request::routeIs('lease_flat.*') ? 'active' : '' }}">
                            <i class="	fab fa-atlassian"></i>
                            <p>
                                Lease Application
                            </p>
                        </a>
                    </li>

                    @php
                        $hasLeaseApplication = \App\Models\LeaseApplication::where('tenant_id', auth()->id())
                            ->where('status', 2)
                            ->exists();
                    @endphp

                    @if ($hasLeaseApplication)
                        <li class="nav-item">
                            <a href="{{ route('lease_payment.index') }}"
                                class="nav-link {{ Request::routeIs('lease_payment.*') ? 'active' : '' }}">
                                <i class="fab fa-amazon-pay"></i>
                                <p>
                                    Payment
                                </p>
                            </a>
                        </li>
                    @endif

                    @if ($hasLeaseApplication)
                        <li class="nav-item">
                            <a href="{{ route('maintenance_request.index') }}"
                                class="nav-link {{ Request::routeIs('maintenance_request.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>
                                    Maintenance Request
                                </p>
                            </a>
                        </li>
                    @endif

                    @if ($hasLeaseApplication)
                        <li class="nav-item">
                            <a href="{{ route('amenity_booking.index') }}"
                                class="nav-link {{ Request::routeIs('amenity_booking.*') ? 'active' : '' }}">
                                <i class="fab fa-acquisitions-incorporated"></i>
                                <p>
                                    Aminity Booking Details
                                </p>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        @php
                            $unreadCount = \App\Models\Chat::where('user_read', 1)
                                ->where('user_id', auth()->id())
                                ->count();
                        @endphp
                        <a href="{{ route('tenant_chat.create') }}" id="chat-button"
                            class="nav-link {{ Request::routeIs('tenant_chat.create') ? 'active' : '' }}"
                            onclick="markChatsAsRead(event)">
                            <i class="nav-icon fas fa-comments"></i>
                            <p>
                                Chat @if ($unreadCount > 0)
                                    <span class="badge badge-danger" id="unread-count">{{ $unreadCount }}</span>
                                @endif
                            </p>
                        </a>
                    </li>

                    <script>
                        function markChatsAsRead(event) {
                            event.preventDefault(); // Prevent default link behavior

                            const url = "{{ route('update_user_read_status') }}"; // Route for updating read status
                            const chatPage = "{{ route('tenant_chat.create') }}"; // Chat page route

                            fetch(url, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Content-Type': 'application/json',
                                    },
                                    body: JSON.stringify({}),
                                })
                                .then(response => {
                                    if (response.ok) {
                                        return response.json();
                                    }
                                    throw new Error('Failed to update read status');
                                })
                                .then(() => {
                                    window.location.href = chatPage; // Redirect to chat page
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    // Redirect to chat page even if the fetch fails
                                    window.location.href = chatPage;
                                });
                        }
                    </script>

                    <li class="nav-item">
                        <a href="{{ route('change_password.edit', ['change_password' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('change_password.*') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-500px"></i>
                            <p>
                                Change Password
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('tenant_update_profile.edit', ['tenant_update_profile' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('tenant_update_profile.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Update Profile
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
