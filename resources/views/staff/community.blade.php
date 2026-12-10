@extends('layouts.app')
@section('title', 'Community review')
@section('content')
<section style="max-width:1100px;margin:auto;display:grid;gap:16px"><header><h1>Community itinerary review</h1><p>Review public itineraries and hide content that should not be shared.</p></header>
    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
    <div style="overflow-x:auto;background:white;border-radius:14px"><table style="width:100%;border-collapse:collapse"><thead><tr><th style="text-align:left;padding:14px">Itinerary</th><th style="text-align:left;padding:14px">Owner</th><th style="text-align:left;padding:14px">Visibility</th><th style="text-align:left;padding:14px">Action</th></tr></thead><tbody>
        @foreach ($trips as $trip)<tr><td style="padding:14px">{{ $trip->name }}<small style="display:block">{{ $trip->destination }}</small></td><td style="padding:14px">{{ $trip->user?->name ?? 'Deleted user' }}</td><td style="padding:14px">Public</td><td style="padding:14px"><form method="POST" action="{{ route('staff.community.moderate', $trip) }}">@csrf @method('PATCH')<input type="hidden" name="is_public" value="0"><button type="submit">Hide from community</button></form></td></tr>@endforeach
    </tbody></table></div>{{ $trips->links() }}
</section>
@endsection
