<section>
    <header>
        <h5 class="mb-3">Ubah Password</h5>

        <p class="mb-4">
            Gunakan password yang kuat untuk menjaga keamanan akun Anda.
        </p>
    </header>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="current_password" class="form-label">
                Password Saat Ini
            </label>

            <input type="password" class="form-control" id="current_password" name="current_password"
                autocomplete="current-password" required>

            @error('current_password', 'updatePassword')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                Password Baru
            </label>

            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password"
                required>

            @error('password', 'updatePassword')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Konfirmasi Password
            </label>

            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                autocomplete="new-password" required>

            @error('password_confirmation', 'updatePassword')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            @if (session('status') === 'password-updated')
                <div class="alert alert-success mt-3">
                    Password berhasil diperbarui.
                </div>
            @endif
        </div>
    </form>
</section>
