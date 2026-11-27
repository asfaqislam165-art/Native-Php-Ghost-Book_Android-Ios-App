@extends('layouts.admin')

@section('content')
<h1 class="fs-4 fw-bold mb-3">Edit Story: {{ $story->title }}</h1>

<div class="admin-card p-4">
    <form action="{{ route('admin.stories.update', $story) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($story->category_id == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Serial Number</label>
                <input type="number" name="serial_number" value="{{ old('serial_number', $story->serial_number) }}" min="1" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Story Title</label>
            <input type="text" name="title" value="{{ old('title', $story->title) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover Image (Optional)</label>
            <input type="file" name="cover_image" accept="image/*" class="form-control">
            @if($story->cover_image)
                <div class="mt-2 d-flex align-items-center gap-3">
                    <img src="{{ asset('storage/' . $story->cover_image) }}" height="60" class="rounded">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="remCover">
                        <label class="form-check-label text-danger" for="remCover">Remove Cover Image</label>
                    </div>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Story Content</label>
            <textarea name="content" rows="10" class="form-control" required>{{ old('content', $story->content) }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_premium" value="1" id="premiumStory" @checked($story->is_premium)>
                    <label class="form-check-label" for="premiumStory">Premium Story</label>
                </div>
            </div>
            <div class="col-6">
                <input type="number" name="price_usd" value="{{ old('price_usd', $story->price_usd) }}" step="0.01" min="0" class="form-control" placeholder="Individual price USD">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Audio Narration</label>
            <input type="file" name="audio_file" accept="audio/mpeg,audio/mp4,audio/wav,audio/ogg" class="form-control">
            @if($story->audio_file)
                <audio controls class="w-100 mt-2" src="{{ asset('storage/' . $story->audio_file) }}"></audio>
            @endif
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="audio_is_premium" value="1" id="premiumAudio" @checked($story->audio_is_premium)>
                <label class="form-check-label" for="premiumAudio">Premium Audio</label>
            </div>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" @checked($story->is_published)>
            <label class="form-check-label" for="pubSwitch">Published</label>
        </div>

        <button type="submit" class="btn btn-crimson px-4">Update Story</button>
        <a href="{{ route('admin.stories.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection