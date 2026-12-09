@extends('layouts.page', ['layout' => 'admin', 'page' => 'adminBooking', 'title' => 'booking', 'nav' => 'bookings', 'scripts' => ['pages']])

@section('content')
    <a class="link-back" href="{{ route('admin.bookings.index') }}">← <span data-i18n="bookings"></span></a>

    @include('partials.errors')

    <div class="details-layout">
        <div id="details"></div>

        <aside class="details-side" id="side">
            <form class="card side-card" method="post" action="{{ route('admin.bookings.update', $booking) }}">
                @csrf
                @method('PUT')
                <h3 data-i18n="manageBooking"></h3>
                <div class="field">
                    <label for="status" data-i18n="status"></label>
                    <select id="status" name="status"></select>
                </div>
                <div class="field">
                    <label for="driver" data-i18n="driver"></label>
                    <select id="driver" name="driver_id"></select>
                </div>
                <div class="field">
                    <label for="plate" data-i18n="carPlate"></label>
                    <input type="text" id="plate" name="car_plate" maxlength="20" value="{{ old('car_plate', $booking->car_plate) }}" data-i18n-placeholder="carPlatePlaceholder">
                </div>
                <div class="field">
                    <label for="note" data-i18n="internalNote"></label>
                    <textarea id="note" name="internal_note" rows="3">{{ old('internal_note', $booking->internal_note) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block" data-i18n="save"></button>
            </form>

            <div class="card side-card">
                <h3 data-i18n="customer"></h3>
                <strong id="customerName"></strong>
                <a id="customerPhone" href="#"></a>
                <a id="customerEmail" href="#"></a>
            </div>

            <div class="card side-card">
                <dl class="meta-list">
                    <div><dt data-i18n="source"></dt><dd id="metaSource"></dd></div>
                    <div><dt data-i18n="createdAt"></dt><dd id="metaCreated"></dd></div>
                    <div><dt data-i18n="paymentStatus"></dt><dd id="metaPayment"></dd></div>
                </dl>
                @if ($booking->payments->isNotEmpty())
                    <h4 data-i18n="paymentAttempts"></h4>
                    <ul class="plain-list small">
                        @foreach ($booking->payments->sortByDesc('id') as $p)
                            <li>#{{ $p->order_id }} · {{ $p->gateway }} · {{ number_format($p->amount, 0, '.', ' ') }} AMD · <span data-i18n="paymentAttempt_{{ $p->status }}"></span> · {{ $p->created_at->format('d.m.Y H:i') }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </aside>
    </div>
@endsection
