@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-secondary rounded p-4">
            <h6 class="mb-4">Edit Lapangan</h6>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.fields.update', $field->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lapangan</label>
                    <input type="text" class="form-control" id="name" name="name"
                        value="{{ old('name', $field->name) }}" maxlength="255" placeholder="Masukkan nama lapangan"
                        required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $field->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label>

                    <div>
                        @if ($field->image)
                            <img src="{{ asset('storage/' . $field->image) }}" alt="{{ $field->name }}" width="200"
                                height="140" class="rounded" style="object-fit: cover;">
                        @else
                            <p class="text-muted">Tidak ada foto</p>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Ganti Foto Lapangan</label>
                    <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        Biarkan kosong jika tidak ingin mengganti foto.
                    </small>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" @selected(old('status', $field->status) == 'active')>
                            Aktif
                        </option>

                        <option value="inactive" @selected(old('status', $field->status) == 'inactive')>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save me-2"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.fields.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>
@endsection
