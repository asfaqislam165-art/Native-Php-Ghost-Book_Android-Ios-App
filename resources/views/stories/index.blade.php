@extends('layouts.ghostbook')

@section('title', ($pageTitle ?? $category->name) . ' - GhostBook')

@section('content')
<div class="d-flex align-items-center gap-2 mb-3">
    <a href="{{ route('home') }}" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
       style="width: 36px; height: 36px; background-color: #1B1B22; color: #FFFFFF;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="fw-bold fs-5 mb-0 text-white">{{ $pageTitle ?? $category->name }}</h1>
        <small style="color: #A1A1AA;">{{ $stories->total() }} {{ Str::plural('Story', $stories->total()) }}</small>
    </div>
</div>

@if($stories->isEmpty())
    <div class="gb-card p-5 text-center my-4">
        <i class="bi bi-ghost fs-1 mb-2 d-block" style="color: #C65D55;"></i>
        <h5 class="text-white fw-semibold">No Stories Yet</h5>
        <p class="mb-0" style="color: #A1A1AA; font-size: 13px;">The spirits are quiet in this section. Check back soon.</p>
    </div>
@else
    <div class="d-flex flex-column gap-2.5">
        @foreach($stories as $story)
            @php $isFav = in_array($story->id, $userFavouriteIds); @endphp
            <div class="gb-card p-2.5 d-flex align-items-center justify-content-between gap-2">
                <a href="{{ route('stories.show', $story->slug) }}"
                   class="d-flex align-items-center gap-3 text-decoration-none flex-grow-1 overflow-hidden">
                    <!-- Optional Cover Image with Dark-Horror Fallback -->
                    @if($story->cover_image)
                        <img src="{{ asset('storage/' . $story->cover_image) }}" alt="{{ $story->title }}"
                             class="rounded-3 gb-cover flex-shrink-0">
                    @else
                        <div class="gb-cover rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="background: linear-gradient(135deg, #271319, #141418); border: 1px solid rgba(198,93,85,0.3);">
                            <i class="bi bi-book-half" style="color: #C65D55; font-size: 22px;"></i>
                        </div>
                    @endif

                    <div class="overflow-hidden">
                        <span class="badge mb-1" style="background-color: rgba(198,93,85,0.2); color: #e4b59e; font-size: 10px;">
                            #{{ str_pad($story->serial_number, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        @if($story->is_premium)
                            <span class="badge mb-1 ms-1 rounded-pill" style="background:rgba(124,58,237,.25);color:#c4b5fd;font-size:9px"><i class="bi bi-lock-fill me-1"></i>PREMIUM</span>
                        @endif
                        <h2 class="fw-semibold text-white mb-0 text-truncate" style="font-size: 15px;">
                            {{ $story->title }}
                        </h2>
                    </div>
                </a>

                <!-- Favourite (+) / Saved Button on the Right -->
                @auth
                    <form action="{{ route('favourites.toggle', $story) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button type="submit"
                                class="btn rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px; background-color: {{ $isFav ? '#C65D55' : '#25252E' }}; color: #FFFFFF;"
                                title="{{ $isFav ? 'Remove Favourite' : 'Add to Favourites' }}">
                            <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-plus-lg' }}"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="btn rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                       style="width: 42px; height: 42px; background-color: #25252E; color: #A1A1AA;"
                       title="Login to save favourite">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                @endauth
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $stories->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection