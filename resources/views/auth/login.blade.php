@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('home') }}">
            <h3 class="text-primary">
                <i class="fa fa-futbol me-2"></i>GOALFIELD
            </h3>
        </a>
        <h3>Masuk</h3>
    </div>
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                placeholder="Email" required autofocus autocomplete="username">
            <label for="email">Email</label>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required
                autocomplete="current-password">

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">

            <label class="form-check-label" for="remember_me">
                Ingat Saya
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" class="btn btn-primary py-3 w-100 mb-4">
                Masuk
            </button>
        </div>
    </form>
    <p class="text-center mb-2">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar</a>
    </p>

    <p class="text-center mb-0">
        <a href="{{ route('home') }}">
            Kembali ke Beranda
        </a>
    </p>
@endsection
