@extends('layouts.page', ['layout' => 'public', 'page' => 'account', 'title' => 'myBookings', 'nav' => 'my', 'scripts' => ['pages']])

@section('content')
    <section class="page-head page-head-sm">
        <div class="container">
            <h1 data-i18n="myBookings"></h1>
            <p class="lead">
                <span data-i18n="signedInAs"></span> <strong>{{ auth()->user()->name }}</strong>
                · <a href="{{ route('profile.edit') }}" data-i18n="profile"></a>
            </p>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container">
            <section class="card panel-card">
                <div class="panel-card-head">
                    <h2 data-i18n="myBookings"></h2>
                    <a class="btn btn-accent btn-sm" href="{{ route('booking.create') }}">+ <span data-i18n="newBooking"></span></a>
                </div>
                <div id="accountTable"></div>
            </section>
        </div>
    </section>
@endsection
