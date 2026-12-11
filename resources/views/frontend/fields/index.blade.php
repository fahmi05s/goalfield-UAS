@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <h3 class="mb-4">Daftar Lapangan</h3>
        <p class="mb-4"> Pilij Lapangan futsal favorit Anda</p>

        <form method="GET" action="{{ route('fields.index') }}" class="mb-4">
            <div class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari nama lapangan..."
                    value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>
                <a href="{{ route('fields.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>
        @if ($fields->isEmpty())
            <p class="text-center">Lapangan tidak ditemukan.</p>
        @endif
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
        <div class="mt-4">
            {{ $fields->links() }}
        </div>
    </div>
@endsection
