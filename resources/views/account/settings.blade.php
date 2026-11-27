@extends('layouts.ghostbook')

@section('title', 'Settings - GhostBook')

@section('content')
<h1 class="fw-bold fs-5 text-white mb-3">Account Settings</h1>

<!-- Profile & Optional Avatar Form -->
<div class="gb-card p-3 mb-3">
    <h2 class="fw-semibold fs-6 text-white mb-3">Profile Information</h2>

    <form action="{{ route('settings.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label small" style="color: #A1A1AA;">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control gb-input" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small" style="color: #A1A1AA;">Email Address</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control gb-input" required>
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small" style="color: #A1A1AA;">Profile Avatar (Optional)</label>
            <input type="file" name="avatar" accept="image/*" class="form-control gb-input">
            @error('avatar') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-crimson w-100 py-2.5">Save Profile</button>
    </form>

    @if($user->avatar)
        <form action="{{ route('settings.avatar.remove') }}" method="POST" class="mt-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm w-100 text-danger">Remove Current Photo</button>
        </form>
    @endif
</div>

<!-- Change Password Form -->
<div class="gb-card p-3 mb-3">
    <h2 class="fw-semibold fs-6 text-white mb-3">Change Password</h2>

    <form action="{{ route('settings.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label small" style="color: #A1A1AA;">Current Password</label>
            <input type="password" name="current_password" class="form-control gb-input" required>
            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small" style="color: #A1A1AA;">New Password</label>
            <input type="password" name="password" class="form-control gb-input" required>
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small" style="color: #A1A1AA;">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control gb-input" required>
        </div>

        <button type="submit" class="btn btn-crimson w-100 py-2.5">Update Password</button>
    </form>
</div>
@endsection