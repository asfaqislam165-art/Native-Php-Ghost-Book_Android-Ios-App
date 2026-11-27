@extends('layouts.admin')

@section('content')
<h1 class="fs-4 fw-bold mb-3">Create Advertisement</h1>
<div class="admin-card p-4">
    <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Brand Name</label>
            <input type="text" name="brand_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tagline (Optional)</label>
            <input type="text" name="tagline" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Destination URL</label>
            <input type="url" name="destination_url" placeholder="https://example.com" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Sponsor Media Type</label>
            <select name="media_type" class="form-select" required>
                <option value="image" selected>Image</option>
                <option value="video">Video</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Sponsor Image (Optional)</label>
            <input type="file" name="banner_image" accept="image/jpeg,image/png,image/webp" class="form-control">
            <small class="text-muted">JPG, PNG or WebP • Maximum 5 MB</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Sponsor Video (Optional)</label>
            <input type="file" name="banner_video" accept="video/mp4,video/webm" class="form-control">
            <small class="text-muted">MP4 or WebM • Maximum 20 MB</small>
        </div>
        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="adActive" checked>
            <label class="form-check-label" for="adActive">Active on Home Screen</label>
        </div>
        <button type="submit" class="btn btn-crimson px-4">Create Ad</button>
    </form>
</div>
@endsection