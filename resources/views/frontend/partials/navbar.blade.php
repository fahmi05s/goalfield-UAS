            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="{{ url('/') }}" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-futbol"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    @guest
                        <a href="{{ route('login') }}" class="nav-link">Masuk</a>

                        <a href="{{ route('register') }}" class="btn btn-primary ms-2">
                            Daftar
                        </a>
                    @endguest
                    @auth
                        @if (auth()->user()->role == 'user')
                            <a href="{{ route('cart.index') }}" class="nav-link">
                                <i class="fa fa-shopping-cart me-2"></i>
                                <span class="d-none d-lg-inline-flex">Keranjang</span>
                            </a>
                        @endif
                        @if (auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                <i class="fa fa-tachometer-alt me-2"></i>
                                <span class="d-none d-lg-inline-flex">Dashboard</span>
                            </a>
                        @endif

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <img class="rounded-circle me-lg-2" src="{{ asset('assetsAdmin/img/user.jpg') }}"
                                    alt="" style="width: 40px; height: 40px;">
                                <span class="d-none d-lg-inline-flex">{{ auth()->user()->name }}</span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">Profil Saya</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Log Out</button>
                                </form>
                            </div>
                        </div>
                    @endauth

                </div>
            </nav>
