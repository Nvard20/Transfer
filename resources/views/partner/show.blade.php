@extends('layouts.page', ['layout' => 'partner', 'page' => 'partnerConfirmation', 'title' => 'booking', 'nav' => 'list', 'scripts' => ['pages']])

@section('content')
    <div class="narrow">
        @if (session('status') === 'bookingReceived')
            <div class="card confirm-hero">
                <span class="confirm-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="32" height="32"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h2 data-i18n="bookingReceived"></h2>
                <p class="muted" id="confirmLead"></p>
            </div>
        @endif

        <div id="details"></div>

        <div class="page-actions">
            <a class="btn btn-ghost" href="{{ route('partner.index') }}" data-i18n="myBookings"></a>
            <button type="button" class="btn btn-ghost" data-print data-i18n="print"></button>
            <a class="btn btn-primary" href="{{ route('partner.bookings.create') }}">+ <span data-i18n="newBooking"></span></a>
        </div>
    </div>
@endsection
