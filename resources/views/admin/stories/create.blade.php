@extends('layouts.admin')

@section('content')
<h1 class="fs-4 fw-bold mb-3">Create Ghost Story</h1>

<div class="admin-card p-4">
    <form action="{{ route('admin.stories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Serial Number</label>
                <input type="number" name="serial_number" value="{{ old('serial_number', 1) }}" min="1" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Story Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover Image (Optional)</label>
            <input type="file" name="cover_image" accept="image/*" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Story Content</label>
            <textarea name="content" rows="10" class="form-control" required>{{ old('content') }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_premium" value="1" id="premiumStory">
                    <label class="form-check-label" for="premiumStory">Premium Story</label>
                </div>
            </div>
            <div class="col-6">
                <input type="number" name="price_usd" value="{{ old('price_usd') }}" step="0.01" min="0" class="form-control" placeholder="Individual price USD">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Audio Narration (MP3, M4A, WAV or OGG)</label>
            <input type="file" name="audio_file" accept="audio/mpeg,audio/mp4,audio/wav,audio/ogg" class="form-control">
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="audio_is_premium" value="1" id="premiumAudio">
                <label class="form-check-label" for="premiumAudio">Premium Audio</label>
            </div>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" checked>
            <label class="form-check-label" for="pubSwitch">Publish Immediately</label>
        </div>

        <button type="submit" class="btn btn-crimson px-4">Save Story</button>
        <a href="{{ route('admin.stories.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection