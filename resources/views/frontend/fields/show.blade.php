@extends('frontend.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <h3 class="mb-4">Detail Lapangan</h3>
        <a href="{{ route('fields.index') }}" class="btn btn-secondary mb-4">
            <i class="fa fa-arrow-left me-2"></i>
            Kembali
        </a>

        <div class="bg-secondary rounded p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    @if ($field->image)
                        <img src="{{ asset('storage/' . $field->image) }}" class="img-fluid rounded w-100"
                            alt="{{ $field->name }}">
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-futbol fa-5x text-primary"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <h2>{{ $field->name }}</h2>
                    <p>{{ $field->description }}</p>
                    <p>Status:
                        <span class="text-success">Aktif</span>
                    </p>
                    <a href="{{ route('schedules.index', ['field_id' => $field->id]) }}" class="btn btn-primary">
                        <i class="fa fa-calendar-alt me-2"></i>
                        Lihat Jadwal
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
