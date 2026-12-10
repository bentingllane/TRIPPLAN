@extends('layouts.app')
@section('title', auth()->user()->role === 'user' ? 'Help & support' : 'Support inbox')
@section('content')
<section style="max-width:1000px;margin:auto;display:grid;gap:18px"><header><h1>{{ auth()->user()->role === 'user' ? 'Help & support' : 'Support inbox' }}</h1><p>{{ auth()->user()->role === 'user' ? 'Send a request and check for a staff reply here.' : 'Respond to traveler support requests.' }}</p></header>
    @if (session('status'))<p role="status">{{ session('status') }}</p>@endif
    @if (auth()->user()->role === 'user')<form method="POST" action="{{ route('support.store') }}" style="display:grid;gap:10px;padding:18px;background:white;border-radius:14px">@csrf<input name="subject" maxlength="120" placeholder="Subject" required><textarea name="message" maxlength="5000" placeholder="How can we help?" required></textarea><button type="submit">Send request</button></form>@endif
    @foreach ($tickets as $ticket)<article style="padding:18px;background:white;border-radius:14px"><div style="display:flex;justify-content:space-between;gap:12px"><h2>{{ $ticket->subject }}</h2><span>{{ ucfirst($ticket->status) }}</span></div>
        @if (auth()->user()->role !== 'user')<p>From {{ $ticket->user?->name }} · {{ $ticket->user?->email }}</p>@endif
        <p style="white-space:pre-wrap">{{ $ticket->message }}</p>
        @if ($ticket->staff_response)<div style="padding:12px;background:#eef8f6;border-radius:10px"><strong>Staff reply</strong><p style="white-space:pre-wrap">{{ $ticket->staff_response }}</p></div>@endif
        @if (in_array(auth()->user()->role, ['admin', 'staff'], true))<form method="POST" action="{{ route('staff.support.respond', $ticket) }}" style="display:grid;gap:10px;margin-top:14px">@csrf @method('PATCH')<textarea name="staff_response" maxlength="5000" placeholder="Reply to traveler" required>{{ $ticket->staff_response }}</textarea><select name="status"><option value="open" @selected($ticket->status === 'open')>Open</option><option value="resolved" @selected($ticket->status === 'resolved')>Resolved</option></select><button type="submit">Save reply</button></form>@endif
    </article>@endforeach
    {{ $tickets->links() }}
</section>
@endsection
