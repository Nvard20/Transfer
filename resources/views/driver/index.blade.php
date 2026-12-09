@extends('layouts.page', ['layout' => 'driver', 'page' => 'driverTrips', 'title' => 'myTrips', 'nav' => 'trips', 'scripts' => ['pages']])

@section('content')
    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="upcomingTrips"></h2>
        </div>
        <div id="tripsUpcoming"></div>
    </section>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="pastTrips"></h2>
        </div>
        <div id="tripsDone"></div>
    </section>
@endsection
