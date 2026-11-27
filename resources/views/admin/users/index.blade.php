@extends('layouts.admin')

@section('title', 'Users - Admin Panel')

@section('content')
<div class="pb-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h5 class="fw-bold text-white mb-0">
                <i class="bi bi-people me-2" style="color: #C65D55;"></i>Users
            </h5>
            <small style="color: #A1A1AA;">Total: {{ $users->total() }} accounts</small>
        </div>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2 mb-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search by name or email..."
               class="form-control gb-input flex-grow-1">
        <button type="submit" class="btn btn-crimson px-3 rounded-3">
            <i class="bi bi-search"></i>
        </button>
        @if(request('search'))
            <a href="{{ route('admin.users.index') }}"
               class="btn px-3 rounded-3 d-flex align-items-center text-white text-decoration-none"
               style="background-color: #1B1B22; border: 1px solid rgba(255,255,255,0.12);">
                Reset
            </a>
        @endif
    </form>

    @forelse($users as $user)
        <div class="gb-card p-3 mb-2 d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 min-w-0">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}"
                         alt="{{ $user->name }}"
                         class="rounded-circle object-fit-cover flex-shrink-0"
                         style="width: 44px; height: 44px; border: 1px solid rgba(255,255,255,0.15);">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                         style="width: 44px; height: 44px; background-color: {{ $user->isAdmin() ? '#C65D55' : '#272730' }}; font-size: 15px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div class="min-w-0">
                    <div class="fw-semibold text-white text-truncate">{{ $user->name }}</div>
                    <div class="small text-truncate" style="color: #A1A1AA;">{{ $user->email }}</div>
                    <span class="badge rounded-pill mt-1"
                          style="background-color: {{ $user->isAdmin() ? 'rgba(198,93,85,0.25)' : '#272730' }}; color: {{ $user->isAdmin() ? '#fda4af' : '#A1A1AA' }}; font-size: 10px;">
                        {{ strtoupper($user->role) }} · {{ strtoupper($user->membership_tier ?? 'free') }} MEMBER
                    </span>
                </div>
            </div>

            @if(auth()->id() !== $user->id)
                <form method="POST"
                      action="{{ route('admin.users.destroy', $user) }}"
                      onsubmit="return confirm('Delete this user account permanently?');"
                      class="flex-shrink-0 m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-sm px-3 py-2 rounded-3"
                            style="background-color: rgba(198, 93, 85, 0.16); color: #fda4af; border: 1px solid rgba(198, 93, 85, 0.35); font-size: 12px;">
                        <i class="bi bi-trash3 me-1"></i>Delete
                    </button>
                </form>
            @else
                <span class="badge rounded-pill px-2.5 py-1 flex-shrink-0"
                      style="background-color: #272730; color: #A1A1AA; font-size: 11px;">
                    You
                </span>
            @endif
        </div>
    @empty
        <div class="gb-card p-4 text-center" style="color: #A1A1AA;">
            No users found.
        </div>
    @endforelse

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection