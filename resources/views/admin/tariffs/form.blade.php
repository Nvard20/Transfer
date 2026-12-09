@extends('layouts.page', ['layout' => 'admin', 'page' => 'tariff', 'title' => $price ? 'editTariff' : 'addTariff', 'nav' => 'tariffs', 'scripts' => ['pages']])

@section('content')
    @php($back = $isTour ? route('admin.tariffs.index', ['airport' => 'tours']) : route('admin.tariffs.index', ['airport' => $selected['airport']]))
    <a class="link-back" href="{{ $back }}">← <span data-i18n="tariffs"></span></a>

    {{-- Selects are filled by pages.js with translated names; data-selected keeps the values --}}
    <form class="card form-card form-narrow" method="post" action="{{ route('admin.tariffs.update') }}"
          data-tariff-form data-is-tour="{{ $isTour ? 1 : 0 }}">
        @csrf
        @method('PUT')
        <h2 data-i18n="{{ $price ? 'editTariff' : 'addTariff' }}"></h2>
        @include('partials.errors')
        <div class="form-grid">
            @if ($isTour)
                <div class="field span-2">
                    <label for="tourSelect" data-i18n="tour"></label>
                    <select id="tourSelect" name="tour_id" data-selected="{{ $selected['tour'] }}"></select>
                </div>
            @else
                <div class="field span-2">
                    <label for="airport" data-i18n="airport"></label>
                    <select id="airport" name="airport_id" data-selected="{{ $selected['airport'] }}"></select>
                </div>
                <div class="field">
                    <label for="zone" data-i18n="zone"></label>
                    <select id="zone" name="zone_id" data-selected="{{ $selected['zone'] ?? '' }}"></select>
                </div>
            @endif
            <div class="field">
                <label for="vehicle" data-i18n="vehicle"></label>
                <select id="vehicle" name="vehicle_id" data-selected="{{ $selected['vehicle'] ?? '' }}"></select>
            </div>
            <div class="field span-2">
                <label for="price" id="priceLabel"></label>
                <input type="number" id="price" name="price" min="0" step="500" value="{{ old('price', $price ?: '') }}" required>
                <small class="hint" data-i18n="zeroPriceHint"></small>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn btn-ghost" href="{{ $back }}" data-i18n="cancel"></a>
            <button type="submit" class="btn btn-primary" data-i18n="save"></button>
        </div>
    </form>
@endsection
