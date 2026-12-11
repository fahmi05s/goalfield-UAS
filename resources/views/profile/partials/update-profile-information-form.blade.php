<section>
    <header>
        <h5 class="mb-3">Informasi Profil</h5>

        <p class="mb-4">
            Edit nama dan alamat email akun Anda.
        </p>
    </header>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>

            <input type="text" class="form-control" id="name" name="name"
                value="{{ old('name', $user->name) }}" required>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>

            <input type="email" class="form-control" id="email" name="email"
                value="{{ old('email', $user->email) }}" required>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success mt-3">
                    Profil berhasil diperbarui.
                </div>
            @endif
        </div>
    </form>
</section>
