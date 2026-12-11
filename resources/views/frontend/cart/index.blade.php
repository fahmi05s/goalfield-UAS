@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Keranjang Saya</h3>

        <p>Daftar jadwal yang Anda pilih.</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-secondary rounded p-4 mb-4">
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
                            <th>status</th>
                            <th>Aksi</th>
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
                                <td>
                                    @if ($item->schedule->stock <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif ($item->schedule->field->status != 'active')
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @elseif ($item->schedule->date->format('Y-m-d') < today()->format('Y-m-d'))
                                        <span class="badge bg-secondary">Lewat</span>
                                    @elseif (
                                        $item->schedule->date->format('Y-m-d') == today()->format('Y-m-d') &&
                                            $item->schedule->start_time <= now()->format('H:i:s'))
                                        <span class="badge bg-secondary">Lewat</span>
                                    @else
                                        <span class="badge bg-success">Tersedia</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if ($cartItems->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center">
                                    Keranjang masih kosong.
                                </td>
                            </tr>
                        @endif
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

            <a href="{{ route('schedules.index') }}" class="btn btn-primary">
                <i class="fa fa-plus me-2"></i>Tambah Jadwal
            </a>

            @if (!$cartItems->isEmpty())
                <a href="{{ route('booking.checkout') }}" class="btn btn-success">
                    Checkout
                </a>
            @endif

        </div>

    </div>
@endsection
