<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shared itinerary') | TripPlan</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; padding:36px; color:#17324d; background:linear-gradient(180deg,#f5f9fe 0%,#eaf3fc 100%); font-family:Arial,sans-serif; }
        main { width:min(100%,1100px); margin:0 auto; }
        @media(max-width:650px) { body { padding:18px; } }
    </style>
    @stack('styles')
</head>
<body>
    <main>@yield('content')</main>
    @stack('scripts')
</body>
</html>
