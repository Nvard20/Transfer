@extends('layouts.page', ['layout' => 'public', 'page' => 'bookingShow', 'title' => 'booking', 'nav' => 'my', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container details-layout">
            <div>
                <a class="link-back" href="{{ route('account.index') }}">← <span data-i18n="myBookings"></span></a>

                @if (session('status') === 'bookingReceived')
                    <div class="card confirm-hero">
                        <span class="confirm-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="32" height="32"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h1 data-i18n="bookingReceived"></h1>
                        <p class="muted" id="confirmLead"></p>
                    </div>
                @endif

                <div id="details"></div>
            </div>

            <aside class="details-side">
                @can('pay', $booking)
                    <form class="card side-card pay-card" method="post" action="{{ route('bookings.pay', $booking) }}" id="payForm">
                        @csrf
                        <h3 data-i18n="payOnlineTitle"></h3>
                        <p class="muted small" data-i18n="payOnlineHint"></p>
                        <button type="submit" class="btn btn-accent btn-block" data-i18n="payNow"></button>
                    </form>
                @endcan

                <div class="card side-card">
                    <h3 data-i18n="manageBooking"></h3>
                    @can('cancel', $booking)
                        <p class="muted small" data-i18n="manageHint"></p>
                        <a class="btn btn-ghost btn-block" href="{{ route('contact') }}" data-i18n="requestChange"></a>
                        <form method="post" action="{{ route('bookings.cancel', $booking) }}" data-confirm="cancelConfirm">
                            @csrf
                            <button type="submit" class="btn btn-danger-ghost btn-block" data-i18n="cancelBooking"></button>
                        </form>
                        @if ($booking->isPaid())
                            <p class="muted small" data-i18n="refundHint"></p>
                        @endif
                    @else
                        <p class="muted small" data-i18n="manageClosed"></p>
                    @endcan
                    <button type="button" class="btn btn-ghost btn-block" data-print data-i18n="print"></button>
                </div>

                <div class="card side-card">
                    <h3 data-i18n="needHelp"></h3>
                    <a href="tel:+37410000000" data-i18n="contactPhoneValue"></a>
                    <a href="mailto:info@arev-transfer.example" data-i18n="contactEmailValue"></a>
                </div>
            </aside>
        </div>
    </section>
@endsection
