@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Detail Reservasi</h3>

        <div class="bg-secondary rounded p-4 mb-4">

            <h5>Reservasi #{{ $booking->id }}</h5>

            <p>Nama Pelanggan: {{ $booking->user->name }}</p>

            <p>Email: {{ $booking->user->email }}</p>

            <p>Tanggal Reservasi:
                {{ $booking->created_at->format('d-m-Y') }}
            </p>

            <p>Status: {{ $booking->status }}</p>

        </div>
        <div class="bg-secondary rounded p-4 mb-4">
            <h6 class="mb-4">Detail Jadwal Booking</h6>
            <div class="table-responsive">
                <table class="table text-start align-middle table-bordered table-hover">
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
                        @foreach ($booking->bookingDetails as $detail)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $detail->schedule->field->name }}</td>
                                <td>{{ $detail->schedule->date->format('d-m-Y') }}</td>
                                <td>{{ $detail->schedule->start_time }}</td>
                                <td>{{ $detail->schedule->end_time }}</td>
                                <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <h4>
                    Total Harga:
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </h4>

                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
