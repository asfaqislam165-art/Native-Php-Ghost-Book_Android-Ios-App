@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="fs-4 fw-bold mb-0">Manage Stories</h1>
    <a href="{{ route('admin.stories.create') }}" class="btn btn-crimson">+ New Story</a>
</div>

<div class="admin-card p-3 table-responsive">
    <table class="table table-dark align-middle mb-0">
        <thead>
            <tr>
                <th>Serial</th>
                <th>Cover</th>
                <th>Title</th>
                <th>Category</th>
                <th>Access</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stories as $story)
                <tr>
                    <td>#{{ $story->serial_number }}</td>
                    <td>
                        @if($story->cover_image)
                            <img src="{{ asset('storage/' . $story->cover_image) }}" width="44" height="44" class="rounded object-fit-cover">
                        @else
                            <span class="badge bg-secondary">No Image</span>
                        @endif
                    </td>
                    <td>{{ $story->title }}</td>
                    <td>{{ $story->category->name }}</td>
                    <td>
                        @if($story->is_premium)
                            <span class="badge rounded-pill" style="background:rgba(217,183,121,.15);color:#e8c992;">PREMIUM</span>
                        @else
                            <span class="badge rounded-pill bg-secondary">FREE</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.stories.toggle', $story) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $story->is_published ? 'btn-success' : 'btn-secondary' }}">
                                {{ $story->is_published ? 'Published' : 'Unpublished' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.stories.edit', $story) }}" class="btn btn-sm btn-outline-light">Edit</a>
                        <form action="{{ route('admin.stories.destroy', $story) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this story?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $stories->links('pagination::bootstrap-5') }}</div>
</div>
@endsection