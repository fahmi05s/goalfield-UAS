@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Reservasi Saya</h3>

        <p>Riwayat reservasi lapangan Anda.</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @foreach ($bookings as $booking)
            <div class="bg-secondary rounded p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Reservasi #{{ $booking->id }}</h5>
                    @if ($booking->status == 'confirmed')
                        <span class="badge bg-success">Confirmed</span>
                    @elseif ($booking->status == 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @elseif ($booking->status == 'completed')
                        <span class="badge bg-primary">Completed</span>
                    @elseif ($booking->status == 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @endif
                </div>

                <p>
                    Tanggal Reservasi:
                    {{ $booking->created_at->format('d-m-Y') }}
                </p>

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
                            @foreach ($booking->bookingDetails as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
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

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h5 class="mb-0">Total Harga</h5>
                    <h5 class="mb-0 text-white">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </h5>
                </div>

            </div>
        @endforeach
        @if ($bookings->isEmpty())
            <div class="bg-secondary rounded p-4 mb-4 text-center">
                <p class="mb-0">Belum ada reservasi.</p>
            </div>
        @endif

        {{ $bookings->links() }}

        <a href="{{ route('schedules.index') }}" class="btn btn-primary">
            Booking Lagi
        </a>

    </div>
@endsection
