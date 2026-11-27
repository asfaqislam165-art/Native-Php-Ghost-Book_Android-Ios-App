@extends('layouts.ghostbook')

@section('title', $story->title . ' - GhostBook')

@section('content')
<div x-data="storyReader()"
     x-init="init()">
    <!-- Top Reader Toolbar -->
    <div class="gb-reader-toolbar d-flex align-items-center justify-content-between mb-3">
        <a href="{{ $story->category->slug === 'special-ghost-stories' ? route('stories.special') : route('stories.simple') }}"
           class="btn btn-sm rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1"
           style="background-color: #1B1B22; color: #FFFFFF; font-size: 13px;">
            <i class="bi bi-arrow-left"></i> Back
        </a>

        <!-- Font Size Controls & Favourite Toggle -->
        <div class="d-flex align-items-center gap-2">
            <div class="btn-group rounded-3 overflow-hidden" style="background-color: #1B1B22;">
                <button type="button" @click="if(fontSize > 14) fontSize -= 2"
                        class="btn btn-sm text-white px-2.5 py-1.5" title="Decrease Font">A-</button>
                <button type="button" @click="if(fontSize < 26) fontSize += 2"
                        class="btn btn-sm text-white px-2.5 py-1.5" title="Increase Font">A+</button>
            </div>

            @auth
                <form action="{{ route('favourites.toggle', $story) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="btn btn-sm rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1"
                            style="background-color: {{ $isFavourited ? '#C65D55' : '#1B1B22' }}; color: #FFFFFF;">
                        <i class="bi {{ $isFavourited ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                        <span style="font-size: 12px;">{{ $isFavourited ? 'Saved' : 'Save' }}</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-sm rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1"
                   style="background-color: #1B1B22; color: #A1A1AA;">
                    <i class="bi bi-heart"></i>
                    <span style="font-size: 12px;">Save</span>
                </a>
            @endauth

            <!-- Offline Save Button -->
            <button type="button" @click="toggleOffline()"
                    class="btn btn-sm rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1"
                    :style="isOffline ? 'background-color:#C65D55;color:#FFFFFF' : 'background-color:#1B1B22;color:#A1A1AA'"
                    :title="isOffline ? 'Remove from offline library' : 'Save story offline'">
                <i :class="isOffline ? 'bi bi-cloud-check-fill' : 'bi bi-cloud-download'"></i>
                <span style="font-size:12px" x-text="isOffline ? 'Offline' : 'Save offline'"></span>
            </button>
        </div>
    </div>

    <!-- Story Article -->
    <article class="gb-card p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge" style="background-color: rgba(198,93,85,0.25); color: #e4b59e;">
                {{ $story->category->name }} • #{{ $story->serial_number }}
            </span>
            @if($story->is_premium)
                <span class="badge rounded-pill" style="background:rgba(124,58,237,.25);color:#c4b5fd"><i class="bi bi-gem me-1"></i>Premium</span>
            @endif
        </div>

        <h1 class="fw-bold fs-3 text-white mb-3">{{ $story->title }}</h1>

        @if($story->cover_image)
            <img src="{{ asset('storage/' . $story->cover_image) }}" alt="{{ $story->title }}"
                 class="gb-media rounded-3 mb-4">
        @endif

        @if($story->audio_file)
            <div class="gb-card p-3 mb-4" style="background:#15151b">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-semibold text-white"><i class="bi bi-headphones me-2" style="color:#e4b59e"></i>Audio Story</span>
                    @if($story->audio_is_premium)<span class="badge rounded-pill" style="background:rgba(124,58,237,.25);color:#c4b5fd">Premium</span>@endif
                </div>
                @if($canAccessAudio)
                    <audio controls preload="metadata" class="w-100" src="{{ asset('storage/' . $story->audio_file) }}"></audio>
                @else
                    <button type="button" class="btn btn-crimson w-100" onclick="window.location.href='{{ route('account.index') }}'">Upgrade to Ultimate to listen</button>
                @endif
            </div>
        @endif

        <div class="story-body text-white"
             :style="`font-size: ${fontSize}px; line-height: 1.85; color: #E4E4E7; white-space: pre-wrap; overflow-wrap: anywhere; word-break: normal;`">
            {{ $story->content }}
        </div>
    </article>

    <!-- Previous & Next Story Navigation -->
    <div class="row g-2 mb-3">
        <div class="col-6">
            @if($previousStory)
                <a href="{{ route('stories.show', $previousStory->slug) }}"
                   class="gb-card p-3 d-block text-decoration-none h-100">
                    <small class="d-block mb-1" style="color: #A1A1AA; font-size: 11px;">
                        <i class="bi bi-chevron-left"></i> PREVIOUS
                    </small>
                    <span class="fw-semibold text-white d-block text-truncate" style="font-size: 13px;">
                        {{ $previousStory->title }}
                    </span>
                </a>
            @else
                <div class="gb-card p-3 opacity-50 h-100">
                    <small class="d-block mb-1" style="color: #A1A1AA; font-size: 11px;">PREVIOUS</small>
                    <span style="color: #A1A1AA; font-size: 13px;">First Story</span>
                </div>
            @endif
        </div>

        <div class="col-6">
            @if($nextStory)
                <a href="{{ route('stories.show', $nextStory->slug) }}"
                   class="gb-card p-3 d-block text-decoration-none text-end h-100">
                    <small class="d-block mb-1" style="color: #A1A1AA; font-size: 11px;">
                        NEXT <i class="bi bi-chevron-right"></i>
                    </small>
                    <span class="fw-semibold text-white d-block text-truncate" style="font-size: 13px;">
                        {{ $nextStory->title }}
                    </span>
                </a>
            @else
                <div class="gb-card p-3 text-end opacity-50 h-100">
                    <small class="d-block mb-1" style="color: #A1A1AA; font-size: 11px;">NEXT</small>
                    <span style="color: #A1A1AA; font-size: 13px;">End of Series</span>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function storyReader() {
    return {
        fontSize: parseInt(localStorage.getItem('gb_font_size') || '17'),
        isOffline: false,
        story: {
            slug: @json($story->slug),
            title: @json($story->title),
            category: @json($story->category->name),
            content: @json($story->content),
            url: @json(route('stories.show', $story->slug))
        },
        init() {
            this.loadOfflineState();
            this.$watch('fontSize', value => localStorage.setItem('gb_font_size', value));
        },
        loadOfflineState() {
            const saved = JSON.parse(localStorage.getItem('gb_offline_stories') || '[]');
            this.isOffline = saved.some(story => story.slug === this.story.slug);
        },
        toggleOffline() {
            let saved = JSON.parse(localStorage.getItem('gb_offline_stories') || '[]');

            if (this.isOffline) {
                saved = saved.filter(story => story.slug !== this.story.slug);
            } else {
                saved.push({
                    ...this.story,
                    savedAt: new Intl.DateTimeFormat(undefined, { dateStyle: 'medium' }).format(new Date())
                });
            }

            localStorage.setItem('gb_offline_stories', JSON.stringify(saved));
            this.isOffline = !this.isOffline;
        }
    }
}
</script>
@endpush
@endsection