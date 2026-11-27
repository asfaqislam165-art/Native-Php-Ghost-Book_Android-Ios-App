@extends('layouts.ghostbook')

@section('title', 'Offline Library - GhostBook')

@section('content')
<section x-data="offlineLibrary()" x-init="load()">
    <div class="d-flex align-items-end justify-content-between mb-3">
        <div>
            <span style="color:#d9b779;font-size:10px;font-weight:700;letter-spacing:1.5px;">YOUR COLLECTION</span>
            <h1 class="fw-bold fs-5 text-white mb-0">Offline Library</h1>
        </div>
        <button type="button" class="btn btn-sm rounded-pill px-3" @click="clearAll"
                x-show="stories.length" style="background:#261519;color:#fca5a5;border:1px solid rgba(198,93,85,.35);">
            Clear all
        </button>
    </div>

    <div x-show="stories.length === 0" class="gb-card p-5 text-center my-4">
        <i class="bi bi-cloud-slash fs-1 mb-3 d-block" style="color:#C65D55;"></i>
        <h2 class="fw-bold fs-5 text-white">No offline stories</h2>
        <p style="color:#A1A1AA;font-size:13px;">Open a story and tap “Save offline” to read it without internet.</p>
        <a href="{{ route('home') }}" class="btn btn-crimson px-4 py-2">Browse stories</a>
    </div>

    <div class="d-flex flex-column gap-2" x-show="stories.length">
        <template x-for="story in stories" :key="story.slug">
            <article class="gb-card p-3 d-flex align-items-center justify-content-between gap-3">
                <button type="button" @click="openStory(story)"
                        class="d-flex align-items-center gap-3 text-start text-decoration-none flex-grow-1 overflow-hidden border-0 bg-transparent p-0">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:54px;height:54px;background:linear-gradient(135deg,#271319,#15151a);border:1px solid rgba(198,93,85,.22)">
                        <i class="bi bi-book-half" style="color:#e4b59e;font-size:20px;"></i>
                    </div>
                    <div class="overflow-hidden">
                        <small class="d-block text-truncate mb-1" style="color:#e4b59e;font-size:10px" x-text="story.category"></small>
                        <h2 class="fw-semibold text-white mb-0 text-truncate" style="font-size:15px" x-text="story.title"></h2>
                        <small style="color:#83838F" x-text="story.savedAt"></small>
                    </div>
                </button>
                <button type="button" class="btn rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        @click="remove(story.slug)" title="Remove offline story"
                        style="width:38px;height:38px;background:#25252e;color:#fca5a5">
                    <i class="bi bi-trash"></i>
                </button>
            </article>
        </template>
    </div>

    <div x-show="selectedStory" x-cloak class="position-fixed top-0 start-50 translate-middle-x w-100 h-100"
         style="max-width:540px;background:rgba(16,16,20,.98);z-index:80;overflow-y:auto;padding-top:max(16px,env(safe-area-inset-top));padding-bottom:32px">
        <div class="px-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <button type="button" class="btn btn-sm rounded-pill px-3" @click="selectedStory=null" style="background:#1B1B22;color:#fff">
                    <i class="bi bi-arrow-left me-1"></i> Library
                </button>
                <small style="color:#83838F"><i class="bi bi-cloud-check-fill me-1 text-danger"></i> Saved offline</small>
            </div>
            <article class="gb-card p-4">
                <small class="d-block mb-2" style="color:#e4b59e" x-text="selectedStory?.category"></small>
                <h1 class="fw-bold fs-3 text-white mb-4" x-text="selectedStory?.title"></h1>
                <div class="story-body text-white" style="font-size:17px;line-height:1.85;color:#E4E4E7;white-space:pre-wrap;overflow-wrap:anywhere;word-break:normal" x-text="selectedStory?.content"></div>
            </article>
        </div>
    </div>
</section>

@push('scripts')
<script>
function offlineLibrary() {
    return {
        stories: [],
        selectedStory: null,
        load() {
            try {
                this.stories = JSON.parse(localStorage.getItem('gb_offline_stories') || '[]');
            } catch (error) {
                this.stories = [];
            }
        },
        openStory(story) {
            this.selectedStory = story;
        },
        remove(slug) {
            this.stories = this.stories.filter(story => story.slug !== slug);
            localStorage.setItem('gb_offline_stories', JSON.stringify(this.stories));
        },
        clearAll() {
            this.stories = [];
            localStorage.removeItem('gb_offline_stories');
        }
    }
}
</script>
@endpush
@endsection
