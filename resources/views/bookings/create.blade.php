@extends('layouts.page', ['layout' => 'public', 'page' => 'booking', 'title' => 'bookTransfer', 'nav' => 'book', 'scripts' => ['mappicker', 'booking']])

@section('content')
    <section class="page-head page-head-sm">
        <div class="container">
            <h1 data-i18n="bookTransfer"></h1>
            <p class="lead" data-i18n="bookTransferLead"></p>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container">
            @include('partials.errors')
            {{-- Guests fill steps 1–2, then log in; data-continue keeps their choices through the login --}}
            <div data-booking-root
                 data-action="{{ route('bookings.store') }}"
                 @guest data-continue="{{ route('booking.continue') }}" @endguest></div>
        </div>
    </section>
@endsection
