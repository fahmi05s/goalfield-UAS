@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('home') }}">
            <h3 class="text-primary">
                <i class="fa fa-futbol me-2"></i>GOALFIELD
            </h3>
        </a>
        <h3>Daftar</h3>
    </div>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                placeholder="Nama Lengkap" required autofocus autocomplete="name">

            <label for="name">Nama Lengkap</label>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                placeholder="Alamat Email" required autocomplete="username">

            <label for="email">Alamat Email</label>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <!-- Password -->
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required
                autocomplete="new-password">

            <label for="password">Password</label>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                placeholder="Konfirmasi Password" required autocomplete="new-password">

            <label for="password_confirmation">
                Konfirmasi Password
            </label>
            @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary py-3 w-100 mb-4">
            Daftar
        </button>

    </form>

    <p class="text-center mb-2">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </p>

    <p class="text-center mb-0">
        <a href="{{ route('home') }}">
            Kembali ke Beranda
        </a>
    </p>
@endsection
