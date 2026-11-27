@extends('layouts.ghostbook')

@section('title', 'My Favourites - GhostBook')

@section('content')
<div class="mb-3">
    <h1 class="fw-bold fs-5 text-white mb-0">Saved Nightmares</h1>
    <small style="color: #A1A1AA;">Your private collection of bookmarked ghost stories</small>
</div>

@if($favourites->isEmpty())
    <div class="gb-card p-5 text-center my-4">
        <i class="bi bi-bookmark-heart fs-1 mb-2 d-block" style="color: #C65D55;"></i>
        <h5 class="text-white fw-semibold">No Favourites Saved</h5>
        <p class="mb-3" style="color: #A1A1AA; font-size: 13px;">Tap the + button on any story to save it for midnight reading.</p>
        <a href="{{ route('home') }}" class="btn btn-crimson px-4 py-2">Browse Stories</a>
    </div>
@else
    <div class="d-flex flex-column gap-2.5">
        @foreach($favourites as $fav)
            @if($fav->story)
                <div class="gb-card p-2.5 d-flex align-items-center justify-content-between gap-2">
                    <a href="{{ route('stories.show', $fav->story->slug) }}"
                       class="d-flex align-items-center gap-3 text-decoration-none flex-grow-1 overflow-hidden">
                        @if($fav->story->cover_image)
                            <img src="{{ asset('storage/' . $fav->story->cover_image) }}" alt="{{ $fav->story->title }}"
                                 class="rounded-3 gb-cover flex-shrink-0">
                        @else
                            <div class="gb-cover rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="background-color: #271319;">
                                <i class="bi bi-bookmark-fill" style="color: #C65D55;"></i>
                            </div>
                        @endif

                        <div class="overflow-hidden">
                            <small class="d-block" style="color: #e4b59e; font-size: 11px;">
                                {{ $fav->story->category->name }}
                            </small>
                            <h2 class="fw-semibold text-white mb-0 text-truncate" style="font-size: 15px;">
                                {{ $fav->story->title }}
                            </h2>
                        </div>
                    </a>

                    <form action="{{ route('favourites.toggle', $fav->story) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px; background-color: #25252E; color: #fca5a5;"
                                title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            @endif
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $favourites->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection