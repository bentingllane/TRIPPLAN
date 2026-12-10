@extends('layouts.app')
@section('title', 'Manage destinations')
@section('content')
<section style="max-width:1100px;margin:auto;display:grid;gap:20px">
    <header><h1>Manage destinations</h1><p>Add places to TripPlan and publish or unpublish destination listings.</p></header>
    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())<div role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <details style="padding:18px;background:white;border-radius:14px"><summary>Add a destination</summary>
        <form method="POST" action="{{ route('staff.destinations.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:16px">@csrf
            <input name="name" placeholder="Place name" value="{{ old('name') }}" required><input name="region_name" placeholder="Region" value="{{ old('region_name') }}" required>
            <input name="province_name" placeholder="Province"><input name="municipality_name" placeholder="City / municipality"><input name="category" placeholder="Category" required>
            <input name="source_name" placeholder="Information source" required><input name="source_url" type="url" placeholder="Source URL" required>
            <textarea name="summary" placeholder="Short summary" required></textarea><textarea name="description" placeholder="Description" required></textarea>
            <label><input type="checkbox" name="is_published" value="1" checked> Publish immediately</label><button type="submit">Add destination</button>
        </form>
    </details>
    @foreach ($destinations as $destination)
        <details style="padding:18px;background:white;border-radius:14px"><summary>{{ $destination->name }} · {{ $destination->is_published ? 'Published' : 'Hidden' }}</summary>
            <form method="POST" action="{{ route('staff.destinations.update', $destination) }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:16px">@csrf @method('PATCH')
                <input name="name" value="{{ $destination->name }}" required><input name="region_name" value="{{ $destination->region_name }}" required>
                <input name="province_name" value="{{ $destination->province_name }}"><input name="municipality_name" value="{{ $destination->municipality_name }}"><input name="category" value="{{ $destination->category }}" required>
                <input name="source_name" value="{{ $destination->source_name }}" required><input name="source_url" type="url" value="{{ $destination->source_url }}" required>
                <textarea name="summary" required>{{ $destination->summary }}</textarea><textarea name="description" required>{{ $destination->description }}</textarea>
                <select name="is_published"><option value="1" @selected($destination->is_published)>Published</option><option value="0" @selected(!$destination->is_published)>Hidden</option></select><button type="submit">Save changes</button>
            </form>
        </details>
    @endforeach
    {{ $destinations->links() }}
</section>
@endsection
