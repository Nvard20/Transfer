@extends('layouts.page', ['layout' => 'admin', 'page' => 'adminForm', 'title' => $vehicle->exists ? 'editVehicle' : 'addVehicle', 'nav' => 'vehicles', 'scripts' => ['pages']])

@section('content')
    <a class="link-back" href="{{ route('admin.vehicles.index') }}">← <span data-i18n="vehicleTypes"></span></a>

    <form class="card form-card form-narrow" method="post"
          action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}">
        @csrf
        @if ($vehicle->exists) @method('PUT') @endif
        <h2 data-i18n="{{ $vehicle->exists ? 'editVehicle' : 'addVehicle' }}"></h2>
        @include('partials.errors')
        <div class="form-grid">
            @include('admin.partials.translated-fields', ['values' => $vehicle->name ?? []])
            @include('admin.partials.translated-fields', ['values' => $vehicle->description ?? [], 'prefix' => 'desc', 'labels' => ['descHy', 'descEn', 'descRu'], 'required' => false])
            <div class="field">
                <label for="pax" data-i18n="maxPassengers"></label>
                <input type="number" id="pax" name="passengers" min="1" max="60" value="{{ old('passengers', $vehicle->passengers) }}" required>
            </div>
            <div class="field">
                <label for="bags" data-i18n="maxLuggage"></label>
                <input type="number" id="bags" name="luggage" min="0" max="60" value="{{ old('luggage', $vehicle->luggage) }}" required>
            </div>
            <div class="field">
                <label for="factor" data-i18n="priceFactor"></label>
                <input type="number" id="factor" name="factor" min="0.1" step="0.1" value="{{ old('factor', $vehicle->factor) }}" required>
                <small class="hint" data-i18n="priceFactorHint"></small>
            </div>
            <div class="field">
                <label for="icon" data-i18n="icon"></label>
                <select id="icon" name="icon">
                    @foreach (\App\Models\Vehicle::ICONS as $icon)
                        <option value="{{ $icon }}" @selected(old('icon', $vehicle->icon) === $icon) data-i18n="icon_{{ $icon }}"></option>
                    @endforeach
                </select>
            </div>
        </div>
        <label class="checkbox">
            <input type="checkbox" name="active" value="1" @checked(old('active', $vehicle->active))>
            <span data-i18n="active"></span>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="{{ route('admin.vehicles.index') }}" data-i18n="cancel"></a>
            <button type="submit" class="btn btn-primary" data-i18n="save"></button>
        </div>
    </form>
@endsection
