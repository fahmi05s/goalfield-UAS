@extends(auth()->user()->role == 'admin' ? 'admin.layouts.app' : 'frontend.layouts.app')
@section('content')

    <div class="container-fluid pt-4 px-4">

        <h3 class="mb-4">Profil Saya</h3>

        <div class="bg-secondary rounded p-4 mb-4">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-secondary rounded p-4 mb-4">
            @include('profile.partials.update-password-form')
        </div>

    </div>

@endsection