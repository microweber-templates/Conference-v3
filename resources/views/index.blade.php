@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Conference .mw-powered-by,
    body.Conference #footer-logo-footer-layout { display: none !important; }
    .conf-page, .conf-page * { box-sizing: border-box; }
    .conf-page { background: #fff; color: #1c1c1c; font-family: Jost, "Segoe UI", sans-serif; }
    .conf-page h1, .conf-page h2, .conf-page h3, .conf-page h5, .conf-page p, .conf-page a, .conf-page li, .conf-page button, .conf-page label, .conf-page input, .conf-page textarea { font-family: Jost, "Segoe UI", sans-serif; }
    .conf-wrap { width: min(1080px, calc(100% - 40px)); margin: 0 auto; }
    .conf-hero { position: relative; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #2a1033 center / cover no-repeat; text-align: center; }
    .conf-veil { position: absolute; inset: 0; background: rgba(100, 10, 123, 0.57); }
    .conf-hero-copy { position: relative; z-index: 1; padding: 48px 16px; }
    .conf-page h1.conf-title { margin: 0 0 18px; color: #fff; font-size: 82px; line-height: 1.05; font-weight: 700; }
    .conf-page h1.conf-title span { display: block; color: #fff; }
    .conf-page p.conf-venue { margin: 0 0 12px; color: #fff; font-size: 20px; }
    .conf-page p.conf-venue u { color: #fff; }
    .conf-page h1.conf-date { margin: 0; color: #fff; font-size: 48px; font-weight: 500; }
    .conf-about { padding: 72px 0; }
    .conf-about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center; }
    .conf-page h2.conf-h { margin: 0 0 16px; color: #640a7b; font-size: 36px; }
    .conf-page p.conf-lead { margin: 0; color: #1c1c1c; font-size: 18px; line-height: 1.6; }
    .conf-about img { width: 100%; height: auto; display: block; }
    .conf-speakers { padding: 24px 0 72px; text-align: center; }
    .conf-page p.conf-sub { margin: 0 auto 28px; max-width: 640px; color: #1c1c1c; font-size: 20px; }
    .conf-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; text-align: center; }
    .conf-cards img { width: 100%; aspect-ratio: 3 / 4; object-fit: cover; object-position: center top; display: block; }
    .conf-page h5.conf-name { margin: 14px 0 4px; color: #640a7b; font-size: 20px; font-weight: 700; }
    .conf-page p.conf-role { margin: 0 0 8px; color: #1c1c1c; }
    .conf-social { display: flex; justify-content: center; gap: 14px; list-style: none; margin: 0; padding: 0; }
    .conf-page .conf-social a { color: #640a7b; display: inline-flex; }
    .conf-stats { position: relative; background: #2a1033 center / cover no-repeat; }
    .conf-stats .conf-veil { background: rgba(42, 8, 58, 0.45); }
    .conf-stats-row { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; padding: 72px 0; text-align: center; }
    .conf-page h1.conf-stat { margin: 0 0 8px; color: #fff; font-size: 42px; }
    .conf-page p.conf-stat-line { margin: 0; color: #fff; font-size: 18px; }
    .conf-schedule, .conf-ticket, .conf-party, .conf-contact, .conf-partners { padding: 64px 0; }
    .conf-slot { display: flex; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid #eadff0; }
    .conf-page .conf-slot h2 { margin: 0; color: #640a7b; font-size: 22px; }
    .conf-page .conf-slot span { color: #1c1c1c; white-space: nowrap; }
    .conf-page a.conf-download { color: #640a7b; font-weight: 700; }
    .conf-ticket { text-align: center; }
    .conf-page h1.conf-price { margin: 0 0 12px; color: #640a7b; font-size: 64px; }
    .conf-page p.conf-price-note { margin: 0 0 18px; color: #1c1c1c; }
    .conf-page button.conf-buy, .conf-page button.conf-send { background: #640a7b; color: #fff; border: 0; min-height: 52px; padding: 0 28px; cursor: pointer; }
    .conf-party-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .conf-party-photos { display: grid; grid-template-columns: 150px 250px; gap: 16px; justify-content: center; }
    .conf-party-photos img { width: 100%; object-fit: cover; display: block; }
    .conf-party-photos img.conf-wide { grid-column: 1 / -1; height: 280px; }
    .conf-party-photos img.conf-tall { height: 220px; }
    .conf-page h5.conf-party-h { margin: 0 0 6px; color: #640a7b; font-size: 20px; font-weight: 700; }
    .conf-page p.conf-party-p { margin: 0 0 18px; color: #1c1c1c; }
    .conf-form { display: grid; gap: 12px; max-width: 640px; }
    .conf-form input, .conf-form textarea { border: 1px solid #d9c6e2; padding: 12px 14px; color: #1c1c1c; background: #fff; width: 100%; }
    .conf-partners { text-align: center; }
    .conf-logos { display: flex; justify-content: center; align-items: center; gap: 28px; flex-wrap: wrap; margin-top: 24px; }
    .conf-logos img { height: 72px; width: auto; }
    @media (max-width: 800px) {
        .conf-page h1.conf-title { font-size: 32px; line-height: 1.15; margin-bottom: 12px; }
        .conf-page h1.conf-date { font-size: 28px; }
        .conf-about-grid, .conf-cards, .conf-stats-row, .conf-party-grid { grid-template-columns: minmax(0, 1fr); }
        .conf-party-photos { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: 100%; }
        .conf-slot { flex-direction: column; }
        .conf-page .conf-slot span { white-space: normal; }
    }
</style>
@endsection

@section('content')
<div class="conf-page">
    <section class="conf-hero" style="background-image: url('{{ template_asset('img/content/lexandre-pellaes-6vajp0pscx0-unsplashjpg.jpg') }}');">
        <div class="conf-veil"></div>
        <div class="conf-hero-copy">
            <h1 class="conf-title"><span>Search, Promotion and</span><span>Marketing Conference</span></h1>
            <p class="conf-venue"><u>London Technology and Education Centre</u></p>
            <h1 class="conf-date">19 July 2022</h1>
        </div>
    </section>

    <section class="conf-about" id="about">
        <div class="conf-wrap conf-about-grid">
            <div>
                <h2 class="conf-h">About the conference</h2>
                <p class="conf-lead">It is the 5th annual IT conference for meeting professionals from digital media, as well as development and industry fans from all over the world. The main theme this year will be search engine optimisation and promotion.</p>
            </div>
            <img src="{{ template_asset('img/content/vangeline-shaw-xrli-l-kvrw-unsplashjpg.jpg') }}" alt="">
        </div>
    </section>

    <section class="conf-speakers" id="speakers">
        <div class="conf-wrap">
            <h2 class="conf-h">Speakers</h2>
            <p class="conf-sub">The best representatives of the industry will share their experience and projects</p>
            <div class="conf-cards">
                @foreach ([
                    ['img/content/lbert-dera-ilip77sbmoe-unsplashjpg.jpg', 'Sally Armstrong', 'Director of the communications'],
                    ['img/content/an2webp.webp', 'Bertha Farmer', 'Enterpreneur, founder'],
                    ['img/content/anwebp.webp', 'Nell Robertson', 'Marketing lead'],
                    ['img/content/oseph-gonzalez-ifgrcqhznqg-unsplash-1-removebg-preview-3jpg.jpg', 'Jesus McLaughlin', 'Head of Marketing'],
                    ['img/content/irlwebp.webp', 'Nell Robertson', 'Head of SEO deparment'],
                    ['img/content/urica-koletic-7yvzyzeitc8-unsplash-removebg-preview-1jpg.jpg', 'Nell Robertson', 'Marketing in Hey'],
                ] as $person)
                <article>
                    <img src="{{ template_asset($person[0]) }}" alt="{{ $person[1] }}">
                    <h5 class="conf-name">{{ $person[1] }}</h5>
                    <p class="conf-role">{{ $person[2] }}</p>
                    <ul class="conf-social">
                        <li><a href="https://facebook.com/" aria-label="Facebook"><svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a></li>
                        <li><a href="https://twitter.com/" aria-label="Twitter"><svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19.6 7.3c.5-.3.9-.8 1.1-1.4-.5.3-1 .5-1.6.6A2.6 2.6 0 0 0 14.7 9c0 .2 0 .4.1.6-2.2-.1-4.1-1.1-5.4-2.7-.2.4-.3.8-.3 1.3 0 .9.5 1.7 1.2 2.2-.4 0-.8-.1-1.2-.4v.1c0 1.3.9 2.3 2.1 2.6-.2.1-.5.1-.7.1-.2 0-.3 0-.5-.1.3 1 1.2 1.8 2.3 1.8A5.3 5.3 0 0 1 6 16.6 7.4 7.4 0 0 0 10 17.8c4.8 0 7.4-4 7.4-7.4v-.3c.5-.4.9-.8 1.2-1.3-.5.2-1 .4-1.5.4.5-.3.9-.8 1.1-1.3z"/></svg></a></li>
                        <li><a href="https://linkedin.com/in/" aria-label="LinkedIn"><svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.5 9H4V20h2.5V9zM5.2 4C4.4 4 3.8 4.6 3.8 5.4s.6 1.4 1.4 1.4 1.5-.6 1.5-1.4S6 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.3-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.3-1.8 3.2-1.8 2.3 0 4 1.5 4 4.8V20z"/></svg></a></li>
                    </ul>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="conf-stats" style="background-image: url('{{ template_asset('img/content/dwin-andrade-4v1dc-eocwg-unsplashjpg.jpg') }}');">
        <div class="conf-veil"></div>
        <div class="conf-wrap conf-stats-row">
            <div>
                <h1 class="conf-stat">12 Lectures</h1>
                <p class="conf-stat-line">3 day of new connections and collaboration</p>
            </div>
            <div>
                <h1 class="conf-stat">1000+ Guests</h1>
                <p class="conf-stat-line">The conference connect people from all over the would</p>
            </div>
            <div>
                <h1 class="conf-stat">200 Experts</h1>
                <p class="conf-stat-line">Experts from 50 counties are invited to bring you knolage in spheres</p>
            </div>
        </div>
    </section>

    <section class="conf-schedule" id="schedule">
        <div class="conf-wrap">
            <div class="conf-slot"><h2>REGISTRATION</h2><span>08:00 - 08:30</span></div>
            <div class="conf-slot"><h2>Search Engine Optimization Basics and Lifehacks</h2><span>09:00 - 11:00</span></div>
            <div class="conf-slot"><h2>How to reach top rankings in 5 months for the key search query</h2><span>13:30 - 16:00</span></div>
            <div class="conf-slot"><h2>Closing ceremony of the conference day one</h2><span>16:00 - 17:00</span></div>
            <p><a class="conf-download" href="{{ site_url() }}">Download schedule</a></p>
        </div>
    </section>

    <section class="conf-ticket">
        <div class="conf-wrap">
            <h1 class="conf-price">€ 199</h1>
            <p class="conf-price-note">This ticket price is valid until the 1st of July. The final cost will be €220</p>
            <button class="conf-buy" type="button">Buy Tickets</button>
        </div>
    </section>

    <section class="conf-party">
        <div class="conf-wrap conf-party-grid">
            <div class="conf-party-photos">
                <img class="conf-tall" src="{{ template_asset('img/content/ablo-heimplatz-zodcbkeohk8-unsplashjpg.jpg') }}" alt="">
                <img class="conf-tall" src="{{ template_asset('img/content/lexander-popov-f3e6yno3y98-unsplashjpg.jpg') }}" alt="">
                <img class="conf-wide" src="{{ template_asset('img/content/lexander-popov-jfomm1mton4-unsplash-1jpg.jpg') }}" alt="">
            </div>
            <div>
                <h2 class="conf-h">The Great Party</h2>
                <p class="conf-lead">The main topic of the last year’s conference was digital marketing</p>
                <h5 class="conf-party-h">The best European DJ</h5>
                <p class="conf-party-p">For business professionals caught between high OEM price and mediocre print and graphic output, there’s a solution</p>
                <h5 class="conf-party-h">Great atmosphere and new contacts</h5>
                <p class="conf-party-p">Do you want to download free song for ipod? If so, reading this article could save you from getting in to a lot of trouble!</p>
                <h5 class="conf-party-h">Dances and coctails</h5>
                <p class="conf-party-p">Having a baby can be a nerve wracking experience for new parents – not the nine months of pregnancy, I’m talking about after the infant is brought home from the hospital</p>
            </div>
        </div>
    </section>

    <section class="conf-contact" id="contacts">
        <div class="conf-wrap">
            <h2 class="conf-h">Contact Us</h2>
            <p class="conf-lead">We аre here to help and answer any question you might have.</p>
            <form class="conf-form" action="{{ site_url() }}" method="get">
                <label>Your Name<input type="text" name="name"></label>
                <label>Phone<input type="text" name="phone"></label>
                <label>Email<input type="email" name="email"></label>
                <label>Message<textarea name="message" rows="4"></textarea></label>
                <button class="conf-send" type="submit">Send Message</button>
            </form>
        </div>
    </section>

    <section class="conf-partners" id="place">
        <div class="conf-wrap">
            <h2 class="conf-h">Our partners</h2>
            <p class="conf-lead">If you want to become our partner, contact us by email hello@company.com or by phone +44 1234 567 890</p>
            <div class="conf-logos">
                <img src="{{ template_asset('img/content/blob-1.png') }}" alt="">
                <img src="{{ template_asset('img/content/blob-3.png') }}" alt="">
                <img src="{{ template_asset('img/content/blob-2.png') }}" alt="">
                <img src="{{ template_asset('img/content/16.png') }}" alt="">
            </div>
        </div>
    </section>
</div>
@endsection
