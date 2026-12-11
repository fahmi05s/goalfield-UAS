        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="{{ route('admin.dashboard') }}" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-futbol me-2"></i>GOALFIELD</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="{{ asset('assetsAdmin/img/user.jpg') }}" alt=""
                            style="width: 40px; height: 40px;">
                        <div
                            class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                        </div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                        <span>{{ auth()->user()->role }}</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a
                        href="{{ route('admin.dashboard') }}"class="nav-item nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"><i
                            class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a
                        href="{{ route('admin.fields.index') }}"class="nav-item nav-link {{ request()->is('admin/fields*') ? 'active' : '' }}">
                        <i class="fa fa-futbol me-2"></i>Data Lapangan
                    </a>
                    <a href="{{ route('admin.schedules.index') }}"
                        class="nav-item nav-link {{ request()->is('admin/schedules*') ? 'active' : '' }}">
                        <i class="fa fa-calendar-alt me-2"></i>Data Jadwal
                    </a>
                    <a href="{{ route('admin.customers.index') }}"
                        class="nav-item nav-link {{ request()->is('admin/customers*') ? 'active' : '' }}">
                        <i class="fa fa-users me-2"></i>Data Pelanggan
                    </a>
                    <a href="{{ route('admin.bookings.index') }}"
                        class="nav-item nav-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
                        <i class="fa fa-calendar-check me-2"></i>Data Reservasi
                    </a>
                    <a href="{{ route('logout') }}" class="nav-item nav-link"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out-alt me-2"></i>Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->
