@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Checkout</h3>

        <p>Periksa kembali detail reservasi Anda.</p>

        <div class="bg-secondary rounded p-4 mb-4">

            <h5 class="mb-3">Informasi Pelanggan</h5>

            <p>Nama: {{ auth()->user()->name }}</p>

            <p class="mb-0">Email: {{ auth()->user()->email }}</p>

        </div>
        <div class="bg-secondary rounded p-4 mb-4">

            <h5 class="mb-3">Detail Reservasi</h5>

            <div class="table-responsive">
                <table class="table text-start align-middle table-bordered">

                    <thead>
                        <tr class="text-white">
                            <th>No.</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($cartItems as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->schedule->field->name }}</td>
                                <td>{{ $item->schedule->date->format('d-m-Y') }}</td>
                                <td>{{ $item->schedule->start_time }}</td>
                                <td>{{ $item->schedule->end_time }}</td>
                                <td>Rp {{ number_format($item->schedule->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
        <div class="bg-secondary rounded p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">Total Harga</h5>

                <h5 class="mb-0 text-white">
                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                </h5>

            </div>
        </div>
        <div class="d-flex justify-content-between">

            <a href="{{ route('cart.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <form action="{{ route('booking.store') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-primary">
                    Konfirmasi Reservasi
                </button>
            </form>

        </div>
    </div>
@endsection
