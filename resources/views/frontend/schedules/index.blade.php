@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Jadwal Lapangan</h3>

        <p>Pilih jadwal bermain sesuai kebutuhan Anda.</p>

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
        @error('schedule_id')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
        @enderror

        <form method="GET" action="{{ route('schedules.index') }}" class="bg-secondary rounded p-4 mb-4">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Lapangan</label>

                    <select name="field_id" class="form-select">
                        <option value="">Semua Lapangan</option>

                        @foreach ($fields as $field)
                            <option value="{{ $field->id }}" {{ request('field_id') == $field->id ? 'selected' : '' }}>
                                {{ $field->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>

                    <input type="date" name="date" class="form-control" value="{{ request('date') }}"
                        min="{{ date('Y-m-d') }}">
                </div>

            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search me-2"></i>Cari Jadwal
                </button>

                <a href="{{ route('schedules.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </form>

        <div class="bg-secondary rounded p-4">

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
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($schedules as $schedule)
                            <tr>
                                <td>{{ $schedules->firstItem() + $loop->index }}</td>
                                <td>{{ $schedule->field->name }}</td>
                                <td>{{ $schedule->date->format('d-m-Y') }}</td>
                                <td>{{ $schedule->start_time }}</td>
                                <td>{{ $schedule->end_time }}</td>
                                <td>Rp {{ number_format($schedule->price, 0, ',', '.') }}</td>
                                <td>{{ $schedule->stock }}</td>
                                <td>
                                    @if ($schedule->stock > 0)
                                        @guest
                                            <a href="{{ route('login') }}" class="btn btn-sm btn-primary">
                                                Masuk
                                            </a>
                                        @endguest
                                        @auth
                                            @if (auth()->user()->role == 'user')
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    @csrf

                                                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        Booking
                                                    </button>
                                                </form>
                                            @else
                                                -
                                            @endif
                                        @endauth
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            Habis
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        @if ($schedules->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center">
                                    Jadwal tidak ditemukan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $schedules->links() }}
                </div>
            </div>

        </div>

    </div>
@endsection
