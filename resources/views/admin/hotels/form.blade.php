@extends('layouts.page', ['layout' => 'admin', 'page' => 'adminForm', 'title' => $hotel->exists ? 'editHotel' : 'addHotel', 'nav' => 'hotels', 'scripts' => ['pages']])

@section('content')
    <a class="link-back" href="{{ route('admin.hotels.index') }}">← <span data-i18n="hotels"></span></a>

    <form class="card form-card form-narrow" method="post"
          action="{{ $hotel->exists ? route('admin.hotels.update', $hotel) : route('admin.hotels.store') }}">
        @csrf
        @if ($hotel->exists) @method('PUT') @endif
        <h2 data-i18n="{{ $hotel->exists ? 'editHotel' : 'addHotel' }}"></h2>
        @include('partials.errors')
        <div class="form-grid">
            <div class="field span-2">
                <label for="name" data-i18n="name"></label>
                <input type="text" id="name" name="name" value="{{ old('name', $hotel->name) }}" maxlength="255" required>
            </div>
            <div class="field">
                <label for="zone" data-i18n="zone"></label>
                {{-- Options are filled by pages.js (translated zone names); data-selected keeps the value --}}
                <select id="zone" name="zone_id" data-zone-select data-selected="{{ old('zone_id', $hotel->zone_id) }}"></select>
            </div>
            <div class="field">
                <label for="stars" data-i18n="stars"></label>
                <select id="stars" name="stars">
                    @foreach ([1, 2, 3, 4, 5] as $s)
                        <option value="{{ $s }}" @selected((int) old('stars', $hotel->stars) === $s)>{{ str_repeat('★', $s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field span-2">
                <label for="address" data-i18n="address"></label>
                <input type="text" id="address" name="address" value="{{ old('address', $hotel->address) }}" maxlength="255" required>
            </div>
            <div class="field">
                <label for="phone" data-i18n="phone"></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $hotel->phone) }}" maxlength="40">
            </div>
            <div class="field">
                <label for="hotelEmail" data-i18n="email"></label>
                <input type="email" id="hotelEmail" name="email" value="{{ old('email', $hotel->email) }}" maxlength="255">
            </div>
        </div>
        <label class="checkbox">
            <input type="checkbox" name="is_partner" value="1" @checked(old('is_partner', $hotel->is_partner))>
            <span data-i18n="isPartnerHotel"></span>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="{{ route('admin.hotels.index') }}" data-i18n="cancel"></a>
            <button type="submit" class="btn btn-primary" data-i18n="save"></button>
        </div>
    </form>
@endsection
