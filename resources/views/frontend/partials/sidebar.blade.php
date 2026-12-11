        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="{{ url('/') }}" class="navbar-brand mx-4 mb-3">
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
                        @auth
                            <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                            <span>{{ auth()->user()->role }}</span>
                        @endauth

                        @guest
                            <h6 class="mb-0">Pengunjung</h6>
                            <span>Guest</span>
                        @endguest
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="{{ url('/') }}" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">
                        <i class="fa fa-home me-2"></i>Beranda
                    </a>
                    <a href="{{ route('fields.index') }}"
                        class="nav-item nav-link {{ request()->is('lapangan*') ? 'active' : '' }}">
                        <i class="fa fa-futbol me-2"></i>Lapangan
                    </a>
                    <a href="{{ route('schedules.index') }}"
                        class="nav-item nav-link {{ request()->is('jadwal*') ? 'active' : '' }}">
                        <i class="fa fa-calendar-alt me-2"></i>Jadwal
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="nav-item nav-link">
                            <i class="fa fa-sign-in-alt me-2"></i>Masuk
                        </a>

                        <a href="{{ route('register') }}" class="nav-item nav-link">
                            <i class="fa fa-user-plus me-2"></i>Daftar
                        </a>
                    @endguest
                    @auth
                        @if (auth()->user()->role == 'user')
                            <a href="{{ route('cart.index') }}"
                                class="nav-item nav-link {{ request()->is('keranjang*') ? 'active' : '' }}">
                                <i class="fa fa-shopping-cart me-2"></i>Keranjang
                            </a>

                            <a href="{{ route('booking.index') }}"
                                class="nav-item nav-link {{ request()->is('reservasi*') ? 'active' : '' }}">
                                <i class="fa fa-calendar-check me-2"></i>Reservasi Saya
                            </a>
                        @endif
                        @if (auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link">
                                <i class="fa fa-tachometer-alt me-2"></i>Dashboard Admin
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="nav-item nav-link">
                            <i class="fa fa-user me-2"></i>Profil Saya
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->
