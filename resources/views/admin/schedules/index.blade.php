@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="mb-0">Data Jadwal</h6>

                <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus me-2"></i>Tambah Jadwal
                </a>
            </div>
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
            <form action="{{ route('admin.schedules.index') }}" method="GET" class="mb-4">

                <div class="d-flex gap-2">

                    <input type="text" name="search" class="form-control" placeholder="Cari nama lapangan..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                        Reset
                    </a>

                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam mulai</th>
                            <th>Jam selesai</th>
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
                                    @if ($schedule->bookingDetails()->exists())
                                        <span class="text-warning">Sudah Dipesan</span>
                                    @else
                                        <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="fa fa-edit me-1"></i>
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash me-1"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        @if ($schedules->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center">
                                    Data jadwal tidak ditemukan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                {{ $schedules->links() }}
            </div>

        </div>
    </div>
@endsection
