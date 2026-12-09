@extends('layouts.page', ['layout' => 'admin', 'page' => 'adminForm', 'title' => $zone->exists ? 'editZone' : 'addZone', 'nav' => 'zones', 'scripts' => ['pages']])

@section('content')
    <a class="link-back" href="{{ route('admin.zones.index') }}">← <span data-i18n="zones"></span></a>

    <form class="card form-card form-narrow" method="post"
          action="{{ $zone->exists ? route('admin.zones.update', $zone) : route('admin.zones.store') }}">
        @csrf
        @if ($zone->exists) @method('PUT') @endif
        <h2 data-i18n="{{ $zone->exists ? 'editZone' : 'addZone' }}"></h2>
        @include('partials.errors')
        <div class="form-grid">
            @include('admin.partials.translated-fields', ['values' => $zone->name ?? []])
            <div class="field">
                <label for="lat" data-i18n="latitude"></label>
                <input type="number" id="lat" name="lat" step="0.000001" value="{{ old('lat', $zone->lat) }}" required>
            </div>
            <div class="field">
                <label for="lng" data-i18n="longitude"></label>
                <input type="number" id="lng" name="lng" step="0.000001" value="{{ old('lng', $zone->lng) }}" required>
            </div>
            <div class="field span-2">
                <label for="radius_km" data-i18n="radiusKm"></label>
                <input type="number" id="radius_km" name="radius_km" step="0.1" min="0.1" value="{{ old('radius_km', $zone->radius_km) }}" required>
                <small class="hint" data-i18n="zoneCircleHint"></small>
            </div>
        </div>
        <label class="checkbox">
            <input type="checkbox" name="active" value="1" @checked(old('active', $zone->active))>
            <span data-i18n="active"></span>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="{{ route('admin.zones.index') }}" data-i18n="cancel"></a>
            <button type="submit" class="btn btn-primary" data-i18n="save"></button>
        </div>
    </form>
@endsection
