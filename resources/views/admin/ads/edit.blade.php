@extends('layouts.admin')

@section('content')
<h1 class="fs-4 fw-bold mb-3">Edit Advertisement</h1>
<div class="admin-card p-4">
    <form action="{{ route('admin.ads.update', $ad) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Brand Name</label>
            <input type="text" name="brand_name" value="{{ $ad->brand_name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tagline (Optional)</label>
            <input type="text" name="tagline" value="{{ $ad->tagline }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Sponsor Media Type</label>
            <select name="media_type" class="form-select" required>
                <option value="image" @selected($ad->media_type === 'image')>Image</option>
                <option value="video" @selected($ad->media_type === 'video')>Video</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Sponsor Image (Optional)</label>
            <input type="file" name="banner_image" accept="image/jpeg,image/png,image/webp" class="form-control">
            @if($ad->banner_image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $ad->banner_image) }}" height="60" class="rounded me-3">
                    <input type="checkbox" name="remove_banner" value="1" id="remBanner">
                    <label for="remBanner" class="text-danger">Remove Image</label>
                </div>
            @endif
        </div>
        <div class="mb-3">
            <label class="form-label">Sponsor Video (Optional)</label>
            <input type="file" name="banner_video" accept="video/mp4,video/webm" class="form-control">
            @if($ad->banner_video)
                <div class="mt-2 d-flex align-items-center gap-2">
                    <video src="{{ asset('storage/' . $ad->banner_video) }}" height="60" muted></video>
                    <input type="checkbox" name="remove_video" value="1" id="remVideo">
                    <label for="remVideo" class="text-danger">Remove Video</label>
                </div>
            @endif
        </div>
        <div class="mb-3">
            <label class="form-label">Destination URL</label>
            <input type="url" name="destination_url" value="{{ $ad->destination_url }}" class="form-control" required>
        </div>
        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="adActive" @checked($ad->is_active)>
            <label class="form-check-label" for="adActive">Active</label>
        </div>
        <button type="submit" class="btn btn-crimson px-4">Update Ad</button>
    </form>
</div>
@endsection