@extends('layouts.app')

@section('title', $isAdmin ? 'Audit log' : 'My activity')

@section('content')
    <h1>{{ $isAdmin ? 'Audit log' : 'My activity' }}</h1>
    <p>{{ $isAdmin ? 'All recorded activity across TripPlan accounts.' : 'Activity recorded for your account only.' }}</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Time</th><th>Event</th><th>Details</th>@if ($isAdmin)<th>User</th><th>Email</th>@endif<th>IP address</th></tr>
            </thead>
            <tbody>
                @forelse ($auditLogs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ str($log->event)->replace('_', ' ')->title() }}</td>
                        <td>{{ $log->description ?? '—' }}</td>
                        @if ($isAdmin)<td>{{ $log->user?->name ?? '—' }}</td><td>{{ $log->email ?? '—' }}</td>@endif
                        <td>{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $isAdmin ? 6 : 4 }}">No audit activity recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $auditLogs->links() }}
@endsection
