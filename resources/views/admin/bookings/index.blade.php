@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Data Reservasi & Transaksi</h3>

        <div class="row g-4 mb-4">

            <div class="col-sm-6">
                <div class="bg-secondary rounded p-4">
                    <p>Total Reservasi</p>
                    <h4>{{ $totalBookings }}</h4>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="bg-secondary rounded p-4">
                    <p>Total Nilai Reservasi</p>
                    <h4>Rp {{ number_format($totalValue, 0, ',', '.') }}</h4>
                </div>
            </div>

        </div>

        <div class="bg-secondary rounded p-4">

            <form action="{{ route('admin.bookings.index') }}" method="GET" class="mb-4">

                <div class="d-flex gap-2">

                    <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table text-start align-middle table-bordered table-hover">
                    <thead>
                        <tr class="text-white">
                            <th>No.</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Reservasi</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>{{ $bookings->firstItem() + $loop->index }}</td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->created_at->format('d-m-Y') }}</td>
                                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td>{{ $booking->status }}</td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                        class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        @if ($bookings->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center">
                                    Data reservasi tidak ditemukan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection
