<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripPlan invitation</title>
</head>
<body style="margin:0;padding:32px;background:#eef3f7;color:#17324d;font-family:Arial,sans-serif">
    <main style="max-width:560px;margin:0 auto;padding:28px;border-radius:16px;background:#fff">
        <p style="margin:0 0 22px;color:#0879df;font-size:20px;font-weight:700">TripPlan</p>
        <h1 style="margin:0 0 12px;font-size:24px">You’re invited to a trip</h1>
        <p style="color:#61758a;line-height:1.6">{{ $inviterName }} invited you to {{ $role === 'editor' ? 'edit' : 'view' }} <strong>{{ $tripName }}</strong> in {{ $destination }}.</p>
        <p style="margin:24px 0">
            <a href="{{ $inviteUrl }}" style="display:inline-block;padding:13px 20px;border-radius:9px;background:#0879df;color:#fff;text-decoration:none;font-weight:700">Open itinerary</a>
        </p>
        <p style="color:#8190a0;font-size:13px;line-height:1.5">This invitation gives you {{ $role === 'editor' ? 'permission to edit' : 'view-only access to' }} the itinerary. If you were not expecting this invitation, you can ignore this email.</p>
        <p style="color:#8190a0;font-size:12px;word-break:break-all">{{ $inviteUrl }}</p>
    </main>
</body>
</html>
