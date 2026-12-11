@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Data Pelanggan</h3>

        <div class="bg-secondary rounded p-4">

            <form action="{{ route('admin.customers.index') }}" method="GET" class="mb-4">

                <div class="d-flex gap-2">

                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table text-start align-middle table-bordered table-hover">

                    <thead>
                        <tr class="text-white">
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Total Reservasi</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>{{ $customers->firstItem() + $loop->index }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->bookings_count }}</td>
                                <td>{{ $customer->created_at->format('d-m-Y') }}</td>
                            </tr>
                        @endforeach
                        @if ($customers->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center">
                                    Data pelanggan tidak ditemukan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            {{ $customers->links() }}
        </div>
    </div>
@endsection
