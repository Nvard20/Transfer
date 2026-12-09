@extends('layouts.page', ['layout' => 'admin', 'page' => 'bookings', 'title' => 'bookings', 'nav' => 'bookings', 'scripts' => ['pages']])

@section('content')
    <form class="card filter-bar" method="get" action="{{ route('admin.bookings.index') }}">
        <div class="field">
            <label for="fFrom" data-i18n="dateFrom"></label>
            <input type="date" id="fFrom" name="from">
        </div>
        <div class="field">
            <label for="fTo" data-i18n="dateTo"></label>
            <input type="date" id="fTo" name="to">
        </div>
        <div class="field">
            <label for="fStatus" data-i18n="status"></label>
            <select id="fStatus" name="status"></select>
        </div>
        <div class="field field-grow">
            <label for="fSearch" data-i18n="search"></label>
            <input type="search" id="fSearch" name="q" data-i18n-placeholder="searchPlaceholder">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary" data-i18n="filter"></button>
            <a class="btn btn-ghost" href="{{ route('admin.bookings.index') }}" data-i18n="reset"></a>
        </div>
    </form>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 id="foundCount"></h2>
        </div>
        <div id="bookingsTable"></div>
    </section>
@endsection
