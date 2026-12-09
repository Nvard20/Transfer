@extends('layouts.page', ['layout' => 'public', 'page' => 'home', 'title' => 'homeTitle', 'nav' => null, 'scripts' => ['mappicker', 'pages']])

@section('content')
    <!-- Hero + quick search -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-text">
                <span class="eyebrow" data-i18n="heroEyebrow"></span>
                <h1 data-i18n="heroTitle"></h1>
                <p class="lead" data-i18n="heroLead"></p>
                <ul class="hero-points">
                    <li data-i18n="heroPointFixed"></li>
                    <li data-i18n="heroPointFlight"></li>
                    <li data-i18n="heroPointMeet"></li>
                </ul>
            </div>

            <form class="card quick-form" method="get" action="/booking">
                <h2 data-i18n="quickFormTitle"></h2>
                <div class="segmented">
                    <label>
                        <input type="radio" name="Direction" value="Arrival" checked>
                        <span data-i18n="direction_Arrival"></span>
                    </label>
                    <label>
                        <input type="radio" name="Direction" value="Departure">
                        <span data-i18n="direction_Departure"></span>
                    </label>
                    <label>
                        <input type="radio" name="Direction" value="Route">
                        <span data-i18n="direction_Route"></span>
                    </label>
                    <label>
                        <input type="radio" name="Direction" value="Tour">
                        <span data-i18n="direction_Tour"></span>
                    </label>
                </div>
                <div class="field" id="qAirportField">
                    <label for="qAirport" data-i18n="airport"></label>
                    <select id="qAirport" name="AirportId"></select>
                </div>
                <div class="field" id="qHotelField">
                    <label for="qHotel" data-i18n="hotel"></label>
                    <select id="qHotel" name="HotelId"></select>
                </div>
                <!-- Shown when "Pick on map" is selected -->
                <div class="field" id="qMapField" hidden>
                    <div class="map-picker map-picker-sm" id="qMap"></div>
                    <input type="hidden" name="Lat" disabled>
                    <input type="hidden" name="Lng" disabled>
                    <input type="hidden" name="ZoneId" disabled>
                    <input type="hidden" name="Address" disabled>
                </div>
                <!-- "Any route" tab: A (from) and B (to) on the map -->
                <div class="field" id="qRouteField" hidden>
                    <div class="map-picker map-picker-sm" id="qRoute"></div>
                    <input type="hidden" name="FromLat" disabled>
                    <input type="hidden" name="FromLng" disabled>
                    <input type="hidden" name="FromAddress" disabled>
                    <input type="hidden" name="ToLat" disabled>
                    <input type="hidden" name="ToLng" disabled>
                    <input type="hidden" name="ToAddress" disabled>
                    <input type="hidden" name="DistanceKm" disabled>
                </div>
                <div class="field" id="qTourField" hidden>
                    <label for="qTour" data-i18n="tour"></label>
                    <select id="qTour" name="TourId" disabled></select>
                </div>
                <div class="field-pair">
                    <div class="field">
                        <label for="qDate" data-i18n="date"></label>
                        <input type="date" id="qDate" name="Date">
                    </div>
                    <div class="field">
                        <label for="qPassengers" data-i18n="passengers"></label>
                        <input type="number" id="qPassengers" name="Passengers" value="2" min="1" max="18">
                    </div>
                </div>
                <button type="submit" class="btn btn-accent btn-block" data-i18n="findCar"></button>
                <p class="muted small center" id="qFrom"></p>
            </form>
        </div>
    </section>

    <!-- How it works -->
    <section class="section">
        <div class="container">
            <h2 class="section-title" data-i18n="howItWorks"></h2>
            <div class="steps-grid">
                <div class="step-card">
                    <span class="step-card-num">1</span>
                    <h3 data-i18n="how1Title"></h3>
                    <p data-i18n="how1Text"></p>
                </div>
                <div class="step-card">
                    <span class="step-card-num">2</span>
                    <h3 data-i18n="how2Title"></h3>
                    <p data-i18n="how2Text"></p>
                </div>
                <div class="step-card">
                    <span class="step-card-num">3</span>
                    <h3 data-i18n="how3Title"></h3>
                    <p data-i18n="how3Text"></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fleet -->
    <section class="section section-alt">
        <div class="container">
            <h2 class="section-title" data-i18n="ourFleet"></h2>
            <div class="fleet-grid" id="fleet"></div>
        </div>
    </section>

    <!-- Destinations -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title" data-i18n="popularDestinations"></h2>
                <a class="link-arrow" href="/prices"><span data-i18n="allPrices"></span> →</a>
            </div>
            <div class="zone-grid" id="zones"></div>
        </div>
    </section>

    <!-- Tours from the hotel -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title" data-i18n="toursTitle"></h2>
                <a class="link-arrow" href="/prices?airport=tours"><span data-i18n="allPrices"></span> →</a>
            </div>
            <p class="muted section-lead" data-i18n="toursLead"></p>
            <div class="zone-grid" id="tours"></div>
        </div>
    </section>

    <!-- Partner CTA -->
    <section class="section">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2 data-i18n="partnerCtaTitle"></h2>
                    <p data-i18n="partnerCtaText"></p>
                </div>
                <a class="btn btn-light" href="/contact" data-i18n="becomePartner"></a>
            </div>
        </div>
    </section>
@endsection
