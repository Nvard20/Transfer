@extends('layouts.page', ['layout' => 'partner', 'page' => 'partnerCreate', 'title' => 'newBooking', 'nav' => 'create', 'scripts' => ['booking']])

@section('content')
    <p class="muted panel-lead" data-i18n="partnerCreateLead"></p>
    @include('partials.errors')
    <div data-booking-root data-action="{{ route('partner.bookings.store') }}" data-fixed-hotel="{{ auth()->user()->hotel_id }}"></div>
@endsection
