@extends('layouts.app')

@section('title', 'User itineraries')

@section('content')
<style>
    .admin-itineraries { max-width:1280px; margin:0 auto; display:grid; gap:22px; }
    .admin-itineraries-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:18px; }
    .admin-itineraries-heading h1 { margin:0; }
    .admin-itineraries-heading p { margin:8px 0 0; color:#647d96; font-size:13px; }
    .itinerary-filter { display:flex; align-items:flex-end; flex-wrap:wrap; gap:10px; padding:16px; border:1px solid #d4e7f7; border-radius:15px; background:#fff; box-shadow:0 8px 24px rgba(20,86,145,.06); }
    .itinerary-filter label { display:grid; gap:6px; color:#47647d; font-size:11px; font-weight:750; }
    .itinerary-filter input,.itinerary-filter select { min-height:40px; padding:0 11px; border:1px solid #cbdfee; border-radius:9px; color:#173b60; background:#fff; font:inherit; font-size:12px; }
    .itinerary-filter input { width:min(360px,60vw); }
    .itinerary-filter button { min-height:40px; padding:0 15px; border:0; border-radius:9px; color:#fff; background:#176dcc; font:inherit; font-size:12px; font-weight:800; cursor:pointer; }
    .itinerary-filter button:hover { background:#1056a5; }
    .itinerary-filter a { min-height:40px; display:inline-flex; align-items:center; padding:0 10px; color:#176dcc; font-size:12px; font-weight:700; text-decoration:none; }
    .itinerary-table-wrap { overflow-x:auto; border:1px solid #d4e7f7; border-radius:16px; background:#fff; box-shadow:0 10px 28px rgba(20,86,145,.06); }
    .itinerary-table { width:100%; min-width:950px; border-collapse:collapse; }
    .itinerary-table th,.itinerary-table td { padding:15px 16px; border-bottom:1px solid #e8f0f7; text-align:left; vertical-align:top; }
    .itinerary-table th { color:#52708b; background:#f6fbff; font-size:10px; font-weight:850; letter-spacing:.08em; text-transform:uppercase; }
    .itinerary-table tr:last-child td { border-bottom:0; }
    .itinerary-table td { color:#2b4a66; font-size:12px; }
    .itinerary-owner strong,.itinerary-trip-name { display:block; color:#123d68; font-size:13px; font-weight:800; }
    .itinerary-owner small,.itinerary-trip-destination,.itinerary-updated { display:block; margin-top:4px; color:#7890a5; font-size:10px; }
    .itinerary-dates { white-space:nowrap; color:#3e5f7a; font-weight:700; }
    .itinerary-visibility { display:inline-flex; min-height:24px; align-items:center; padding:0 9px; border-radius:999px; font-size:10px; font-weight:800; }
    .itinerary-visibility.public { color:#176548; background:#e9f8f0; }
    .itinerary-visibility.private { color:#53677b; background:#eef3f7; }
    .itinerary-view { display:inline-flex; min-height:34px; align-items:center; padding:0 11px; border-radius:8px; color:#fff; background:#176dcc; font-size:11px; font-weight:800; text-decoration:none; white-space:nowrap; }
    .itinerary-view:hover { background:#1056a5; }
    .itinerary-empty { padding:45px 20px; color:#6e8599; text-align:center; }
    .itinerary-empty strong { display:block; margin-bottom:6px; color:#17466f; font-size:16px; }
    .itinerary-pagination { display:flex; justify-content:flex-end; }
    .itinerary-pagination nav { display:flex; gap:6px; }
    .itinerary-pagination a,.itinerary-pagination span { display:inline-flex; min-width:34px; min-height:34px; align-items:center; justify-content:center; padding:0 9px; border:1px solid #d4e7f7; border-radius:8px; color:#176dcc; background:#fff; font-size:11px; text-decoration:none; }
    .itinerary-pagination span[aria-current="page"] { color:#fff; background:#176dcc; border-color:#176dcc; }
    html[data-theme="dark"] .itinerary-filter,html[data-theme="dark"] .itinerary-table-wrap,html[data-theme="dark"] .itinerary-pagination a,html[data-theme="dark"] .itinerary-pagination span { border-color:#4e7fa3; background:#205077; }
    html[data-theme="dark"] .itinerary-filter label,html[data-theme="dark"] .itinerary-table td { color:#c8deed; }
    html[data-theme="dark"] .itinerary-filter input,html[data-theme="dark"] .itinerary-filter select { border-color:#5d8caf; color:#e8f4fb; background:#183f60; }
    html[data-theme="dark"] .itinerary-table th { color:#c4dcec; background:#1b4669; }
    html[data-theme="dark"] .itinerary-table th,html[data-theme="dark"] .itinerary-table td { border-color:#4e7fa3; }
    html[data-theme="dark"] .itinerary-owner strong,html[data-theme="dark"] .itinerary-trip-name,html[data-theme="dark"] .itinerary-empty strong { color:#f0f8ff; }
    html[data-theme="dark"] .itinerary-owner small,html[data-theme="dark"] .itinerary-trip-destination,html[data-theme="dark"] .itinerary-updated { color:#a9c4d7; }
    @media (max-width:700px) {
        .admin-itineraries-heading { align-items:flex-start; flex-direction:column; gap:4px; }
        .itinerary-filter { align-items:stretch; flex-direction:column; }
        .itinerary-filter label,.itinerary-filter input,.itinerary-filter select,.itinerary-filter button { width:100%; }
        .itinerary-filter a { justify-content:center; }
    }
</style>

<section class="admin-itineraries">
    <header class="admin-itineraries-heading">
        <div><h1>User itineraries</h1><p>Review every trip created by an approved account, including private plans.</p></div>
    </header>

    <form class="itinerary-filter" method="GET" action="{{ route('admin.itineraries.index') }}">
        <label>Search trip or owner<input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Trip name, destination, name, or email"></label>
        <label>Visibility<select name="visibility"><option value="all" @selected($visibility === 'all')>All itineraries</option><option value="public" @selected($visibility === 'public')>Public</option><option value="private" @selected($visibility === 'private')>Private</option></select></label>
        <button type="submit">Filter itineraries</button>
        @if (($filters['q'] ?? '') !== '' || $visibility !== 'all')<a href="{{ route('admin.itineraries.index') }}">Clear filters</a>@endif
    </form>

    <div class="itinerary-table-wrap">
        @if ($trips->isEmpty())
            <div class="itinerary-empty"><strong>No itineraries found</strong>New user trips will appear here automatically.</div>
        @else
            <table class="itinerary-table">
                <thead><tr><th>Itinerary</th><th>Owner</th><th>Travel dates</th><th>Travelers</th><th>Budget</th><th>Visibility</th><th>Updated</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach ($trips as $trip)
                        <tr>
                            <td><span class="itinerary-trip-name">{{ $trip->name }}</span><span class="itinerary-trip-destination">{{ $trip->destination }}</span></td>
                            <td><div class="itinerary-owner"><strong>{{ $trip->user?->name ?? 'Deleted account' }}</strong><small>{{ $trip->user?->email ?? 'Owner unavailable' }}</small></div></td>
                            <td class="itinerary-dates">{{ $trip->start_date->format('M j, Y') }}<br>to {{ $trip->end_date->format('M j, Y') }}</td>
                            <td>{{ $trip->travelers }}</td>
                            <td>PHP {{ number_format($trip->group_budget) }}</td>
                            <td><span class="itinerary-visibility {{ $trip->is_public ? 'public' : 'private' }}">{{ $trip->is_public ? 'Public' : 'Private' }}</span></td>
                            <td><span class="itinerary-updated">{{ $trip->updated_at->diffForHumans() }}</span></td>
                            <td><a class="itinerary-view" href="{{ route('admin.itineraries.show', $trip) }}">View details</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @if ($trips->hasPages())<div class="itinerary-pagination">{{ $trips->links() }}</div>@endif
</section>
@endsection
