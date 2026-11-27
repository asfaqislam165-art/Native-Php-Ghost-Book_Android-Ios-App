@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="fs-4 fw-bold mb-0">Manage Advertisements</h1>
    <a href="{{ route('admin.ads.create') }}" class="btn btn-crimson">+ New Ad</a>
</div>

<div class="admin-card p-3 table-responsive">
    <table class="table table-dark align-middle mb-0">
        <thead>
            <tr>
                <th>Brand</th>
                <th>Banner</th>
                <th>URL</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ads as $ad)
                <tr>
                    <td>{{ $ad->brand_name }}</td>
                    <td>
                        @if(($ad->media_type ?? 'image') === 'video' && $ad->banner_video)
                            <video src="{{ asset('storage/' . $ad->banner_video) }}" width="72" height="48" muted class="rounded object-fit-contain"></video>
                        @elseif($ad->banner_image)
                            <img src="{{ asset('storage/' . $ad->banner_image) }}" width="72" height="48" class="rounded object-fit-contain">
                        @else
                            <span class="badge bg-secondary">Text Banner</span>
                        @endif
                    </td>
                    <td class="text-truncate" style="max-width: 180px;">{{ $ad->destination_url }}</td>
                    <td>
                        <form action="{{ route('admin.ads.toggle', $ad) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $ad->is_active ? 'btn-success' : 'btn-secondary' }}">
                                {{ $ad->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.ads.edit', $ad) }}" class="btn btn-sm btn-outline-light">Edit</a>
                        <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this ad?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection