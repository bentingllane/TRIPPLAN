@extends('layouts.app')

@section('title', 'Audit log')

@section('content')
    <h1>Audit log</h1>
    <p>Recent account security activity.</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Time</th><th>Event</th><th>Details</th><th>User</th><th>Email</th><th>IP address</th></tr>
            </thead>
            <tbody>
                @forelse ($auditLogs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ str($log->event)->replace('_', ' ')->title() }}</td>
                        <td>{{ $log->description ?? '—' }}</td>
                        <td>{{ $log->user?->name ?? '—' }}</td>
                        <td>{{ $log->email ?? '—' }}</td>
                        <td>{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No audit activity recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $auditLogs->links() }}
@endsection
