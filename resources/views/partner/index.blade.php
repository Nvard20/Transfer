@extends('layouts.page', ['layout' => 'partner', 'page' => 'partnerList', 'title' => 'myBookings', 'nav' => 'list', 'scripts' => ['pages']])

@section('content')
    <div class="card partner-head">
        <div>
            <span class="muted small" data-i18n="hotel"></span>
            <h2 id="hotelName"></h2>
            <span class="muted" id="hotelAddress"></span>
        </div>
        <div class="partner-head-stats">
            <div><strong id="totalCount"></strong><span data-i18n="totalBookings"></span></div>
            <div><strong id="upcomingCount"></strong><span data-i18n="upcoming"></span></div>
        </div>
        <a class="btn btn-accent" href="{{ route('partner.bookings.create') }}">+ <span data-i18n="newBooking"></span></a>
    </div>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="myBookings"></h2>
        </div>
        <div id="partnerTable"></div>
    </section>
@endsection
