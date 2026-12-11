@extends('admin.layouts.app')

@section('content')
    <style>
        .pagination .page-link {
            font-size: 14px;
            padding: 5px 10px;
        }
        
    </style>

    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="mb-0">Data Lapangan</h6>

                <a href="{{ route('admin.fields.create') }}" class="btn btn-success">
                    <i class="fa fa-plus me-2"></i>
                    Tambah Lapangan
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

            <form action="{{ route('admin.fields.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari Nama lapangan"
                        value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fa fa-search me-2"></i>
                        Cari
                    </button>
                    <a href="{{ route('admin.fields.index') }}" class="btn btn-secondary">
                        <i class="fa fa-sync-alt me-1"></i>Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama Lapangan</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($fields as $field)
                            <tr>
                                <td>{{ $fields->firstItem() + $loop->index }}</td>
                                <td>
                                    @if ($field->image)
                                        <img src="{{ asset('storage/' . $field->image) }}" alt="{{ $field->name }}"
                                            width="100" height="70" class="rounded" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td>{{ $field->name }}</td>
                                <td>{{ $field->description }}</td>
                                <td>{{ $field->status }}</td>
                                <td>
                                    <a href="{{ route('admin.fields.edit', $field->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('admin.fields.destroy', $field->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus lapangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{ $fields->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
