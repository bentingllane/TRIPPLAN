@extends('layouts.app')

@section('title', 'Home')

@push('styles')
<style>
    .welcome { margin: -2px 0 16px; color: #7b8794; font-size: 15px; }
    .welcome strong { color: #17324d; }
    h1 { margin: 0 0 10px; font-size: clamp(30px, 4vw, 48px); }
    .intro { margin: 0 0 22px; color: #7b8794; font-size: 16px; }
    .search-form { display: flex; max-width: 780px; gap: 12px; padding: 10px; border: 1px solid #edf0f3; border-radius: 14px; background: white; box-shadow: 0 3px 12px rgba(24,52,79,.04); }
    .search-form input { flex: 1; min-width: 0; padding: 13px; border: 0; outline: 0; color: #17324d; font: inherit; font-size: 15px; }
    .search-form button { padding: 13px 24px; border: 0; border-radius: 9px; color: white; background: #0879df; font-size: 14px; font-weight: 700; cursor: pointer; }
    .dashboard-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(350px, .85fr); align-items: start; gap: 34px; margin-top: 34px; }
    .section-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 0 16px; }
    .section-heading h2 { margin: 0; font-size: 21px; }
    .section-heading a { color: #0879df; text-decoration: none; font-size: 13px; font-weight: 700; }
    .trip-card { overflow: hidden; border: 1px solid #e9eef3; border-radius: 14px; background: white; box-shadow: 0 4px 14px rgba(24,52,79,.06); }
    .trip-photo { position: relative; height: 300px; background: #d7e7eb url('https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=1100&auto=format&fit=crop') center 54%/cover; }
    .trip-badge { position: absolute; top: 16px; right: 16px; padding: 8px 12px; border-radius: 99px; color: #0879df; background: white; font-size: 12px; font-weight: 700; }
    .trip-info { padding: 18px 20px 20px; }
    .trip-title-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .trip-title-row h3 { margin: 0; font-size: 19px; }
    .trip-title-row a { color: #7890a4; text-decoration: none; }
    .trip-meta { margin: 7px 0 14px; color: #7b8794; font-size: 13px; }
    .trip-people { display: flex; align-items: center; gap: 6px; color: #7b8794; font-size: 12px; }
    .avatar { display: grid; width: 27px; height: 27px; place-items: center; border: 2px solid white; border-radius: 50%; color: white; background: #2994a8; font-size: 10px; font-weight: 700; }
    .avatar:nth-child(2) { background: #ec9c73; } .avatar:nth-child(3) { background: #8070b3; }
    .trip-people .days { margin-left: auto; }
    .new-trip { display: block; margin-top: 12px; padding: 14px; border-radius: 10px; color: white; background: #0879df; text-align: center; text-decoration: none; font-size: 14px; font-weight: 700; }
    .inspiration-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .inspiration-card { overflow: hidden; border-radius: 12px; background: white; text-decoration: none; box-shadow: 0 3px 12px rgba(24,52,79,.05); }
    .inspiration-card img { display: block; width: 100%; height: 150px; object-fit: cover; }
    .inspiration-copy { padding: 12px 14px 15px; }
    .inspiration-copy h3 { margin: 0 0 5px; font-size: 15px; }
    .inspiration-copy p { margin: 0; color: #7b8794; font-size: 12px; }
    .empty-result { display: none; padding: 18px; border-radius: 12px; color: #718096; background: white; text-align: center; font-size: 13px; }
    .trip-saved-message { margin: 0 0 22px; padding: 14px 18px; border: 1px solid #bce8d0; border-radius: 11px; color: #176b46; background: #e9f8f0; font-size: 14px; }
    @media (max-width: 900px) {
        .welcome { font-size: 13px; }
        h1 { font-size: clamp(23px, 6vw, 29px); }
        .intro { margin-bottom: 17px; font-size: 13px; }
        .search-form { gap: 8px; padding: 8px; border-radius: 12px; }
        .search-form input { padding: 8px; font-size: 12px; }
        .search-form button { padding: 9px 14px; font-size: 13px; }
        .dashboard-grid { display: block; margin-top: 0; }
        .dashboard-grid section { margin-top: 19px; }
        .section-heading { margin-bottom: 9px; }
        .section-heading h2 { font-size: 15px; }
        .section-heading a { font-size: 11px; }
        .trip-photo { height: 172px; }
        .trip-badge { top: 10px; right: 10px; padding: 5px 8px; font-size: 9px; }
        .trip-info { padding: 11px 13px 12px; }
        .trip-title-row h3 { font-size: 14px; }
        .trip-meta { margin: 4px 0 9px; font-size: 10px; }
        .trip-people { gap: 4px; font-size: 10px; }
        .avatar { width: 19px; height: 19px; font-size: 8px; }
        .new-trip { margin-top: 9px; padding: 10px; font-size: 11px; }
        .inspiration-grid { gap: 10px; }
        .inspiration-card img { height: 94px; }
        .inspiration-copy { padding: 8px 9px 10px; }
        .inspiration-copy h3 { font-size: 12px; }
        .inspiration-copy p { font-size: 9px; }
    }
</style>
@endpush

@section('content')
@if (session('trip_saved'))
    <p class="trip-saved-message">{{ session('trip_saved') }}</p>
@endif
<section id="profile">
    <p class="welcome">Good morning, <strong>{{ Str::before(auth()->user()->name, ' ') }}</strong> 👋</p>
    <h1>Where to next?</h1>
    <p class="intro">Search places, experiences &amp; more</p>

    <form class="search-form" id="destination-search" role="search">
        <input id="search-input" type="search" placeholder="⌕ &nbsp; Search destinations, experiences &amp; more" aria-label="Search destinations">
        <button type="submit">Search</button>
    </form>
</section>

<div class="dashboard-grid">
<section id="next-trip">
    <div class="section-heading">
        <h2>Your next adventure</h2>
        <a href="{{ route('explore') }}">View all</a>
    </div>
    <article class="trip-card">
        <div class="trip-photo" role="img" aria-label="Tropical island in El Nido, Palawan">
            <span class="trip-badge">✦ 8% ready</span>
        </div>
        <div class="trip-info">
            <div class="trip-title-row"><h3>El Nido escape</h3><a href="#next-trip" aria-label="Trip options">•••</a></div>
            <p class="trip-meta">📍 El Nido, Palawan &nbsp;·&nbsp; Jul 12 – 16, 2025</p>
            <div class="trip-people">
                <span class="avatar">A</span><span class="avatar">M</span><span class="avatar">J</span>
                <span>+2</span><span class="days">◷ &nbsp; 4 days · 2 nights</span>
            </div>
        </div>
    </article>
    <a class="new-trip" href="{{ route('trips.create') }}">＋ &nbsp; Plan a new trip</a>
</section>

<section id="inspiration">
    <div class="section-heading">
        <h2>A little inspiration</h2>
        <a href="{{ route('explore') }}">Explore all</a>
    </div>
    <div class="inspiration-grid" id="inspiration-grid">
        <a class="inspiration-card" href="#next-trip" data-destination="coron philippines beaches island">
            <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=700&amp;auto=format&amp;fit=crop" alt="Clear blue tropical water">
            <div class="inspiration-copy"><h3>Coron</h3><p>Palawan · Island hopping</p></div>
        </a>
        <a class="inspiration-card" href="#next-trip" data-destination="bali indonesia culture beaches">
            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=700&amp;auto=format&amp;fit=crop" alt="Bali temple and tropical landscape">
            <div class="inspiration-copy"><h3>Bali</h3><p>Indonesia · Culture &amp; beaches</p></div>
        </a>
    </div>
    <p class="empty-result" id="empty-result">No destinations found. Try another search.</p>
</section>
</div>
@endsection

@push('scripts')
<script>
    const searchForm = document.getElementById('destination-search');
    const searchInput = document.getElementById('search-input');
    const cards = [...document.querySelectorAll('.inspiration-card')];
    const emptyResult = document.getElementById('empty-result');

    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach((card) => {
            const matches = !query || card.dataset.destination.includes(query) || card.innerText.toLowerCase().includes(query);
            card.hidden = !matches;
            visibleCount += matches ? 1 : 0;
        });

        emptyResult.style.display = visibleCount ? 'none' : 'block';
        document.getElementById('inspiration').scrollIntoView({ behavior: 'smooth' });
    });
</script>
@endpush
