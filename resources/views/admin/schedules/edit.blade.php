@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-4">
            <h6 class="mb-4">Edit Jadwal</h6>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="field_id" class="form-label">Nama Lapangan</label>

                    <select class="form-select" id="field_id" name="field_id" required>
                        <option value="">Pilih Lapangan</option>

                        @foreach ($fields as $field)
                            <option value="{{ $field->id }}" @selected(old('field_id', $schedule->field_id) == $field->id)>
                                {{ $field->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="date" class="form-label">Tanggal</label>

                    <input type="date" class="form-control" id="date" name="date"
                        value="{{ old('date', \Carbon\Carbon::parse($schedule->date)->format('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label for="start_time" class="form-label">Jam Mulai</label>
                    <input type="time" class="form-control" id="start_time" name="start_time"
                        value="{{ old('start_time', \Carbon\Carbon::parse($schedule->start_time)->format('H:i')) }}"
                        required>
                </div>
                <div class="mb-3">
                    <label for="end_time" class="form-label">Jam Selesai</label>
                    <input type="time" class="form-control" id="end_time" name="end_time"
                        value="{{ old('end_time', \Carbon\Carbon::parse($schedule->end_time)->format('H:i')) }}" required>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="price" name="price"
                        value="{{ old('price', $schedule->price) }}" min="0" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save me-2"></i>
                    Simpan
                </button>

                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
@endsection
