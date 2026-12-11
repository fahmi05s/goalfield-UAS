@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-5 text-center">
            <h1 class="text-primary">GOALFIELD</h1>
            <h2>Booking Lapangan Futsal</h2>
            <p>Mudah, Cepat, dan Praktis.</p>
            <p>Pilih lapangan dan jadwal bermain sesuai kebutuhan Anda.</p>
            <a href="{{ route('schedules.index') }}" class="btn btn-primary me-2">
                Lihat Jadwal
            </a>
            <a href="{{ route('fields.index') }}" class="btn btn-outline-primary">
                Lihat Lapangan
            </a>
        </div>
    </div>

    <div class="container-fluid pt-4 px-4">
        <h3 class="mb-4">Daftar Lapangan</h3>
        <div class="row g-4">
            @foreach ($fields as $field)
                <div class="col-sm-6 col-xl-4">
                    <div class="card bg-secondary h-100">
                        @if ($field->image)
                            <img src="{{ asset('storage/' . $field->image) }}" class="card-img-top"
                                alt="{{ $field->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="text-center py-5">
                                <i class="fa fa-futbol fa-4x text-primary"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $field->name }}</h5>
                            <p class="card-text">{{ $field->description }}</p>
                            <span class="text-success">Tersedia</span>
                            <div class="mt-3">
                                <a href="{{ route('fields.show', $field->id) }}" class="btn btn-primary">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="container-fluid pt-4 px-4">
        <h3 class="text-center mb-3">Cara Booking</h3>
        <p class="text-center mb-4">
            Booking lapangan hanya dengan 3 langkah mudah.
        </p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="bg-secondary rounded p-4 text-center h-100">
                    <i class="fa fa-calendar-alt fa-3x text-primary mb-3"></i>
                    <p class="text-primary">Langkah 1</p>
                    <h5>Pilih Jadwal</h5>
                    <p>Pilih lapangan dan jadwal yang tersedia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-secondary rounded p-4 text-center h-100">
                    <i class="fa fa-shopping-cart fa-3x text-primary mb-3"></i>
                    <p class="text-primary">Langkah 2</p>
                    <h5>Keranjang</h5>
                    <p>Masukkan jadwal ke dalam keranjang.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-secondary rounded p-4 text-center h-100">
                    <i class="fa fa-check-circle fa-3x text-primary mb-3"></i>
                    <p class="text-primary">Langkah 3</p>
                    <h5>Checkout</h5>
                    <p>Selesaikan proses reservasi Anda..</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-5 text-center">

            <i class="fa fa-futbol fa-3x text-primary mb-3"></i>
            <h2>Siap Bermain Futsal?</h2>
            <p>Booking lapangan futsal favorit Anda sekarang!</p>
            <a href="{{ route('schedules.index') }}" class="btn btn-primary">
                <i class="fa fa-calendar-alt me-2"></i>
                Booking Sekarang
            </a>
        </div>
    </div>
@endsection
