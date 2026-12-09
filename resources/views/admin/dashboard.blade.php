@extends('layouts.page', ['layout' => 'admin', 'page' => 'dashboard', 'title' => 'dashboard', 'nav' => 'dashboard', 'scripts' => ['pages']])

@section('content')
    <div class="stat-cards">
        <div class="card stat-card">
            <span class="stat-label" data-i18n="statToday"></span>
            <strong class="stat-value" id="statToday"></strong>
            <span class="muted small" id="statTodayDate"></span>
        </div>
        <div class="card stat-card">
            <span class="stat-label" data-i18n="statTomorrow"></span>
            <strong class="stat-value" id="statTomorrow"></strong>
            <span class="muted small" id="statTomorrowDate"></span>
        </div>
        <div class="card stat-card stat-card-warn">
            <span class="stat-label" data-i18n="statNew"></span>
            <strong class="stat-value" id="statNew"></strong>
            <a class="small" href="{{ route('admin.bookings.index', ['status' => 'New']) }}"><span data-i18n="review"></span> →</a>
        </div>
        <div class="card stat-card">
            <span class="stat-label" data-i18n="statMonthRevenue"></span>
            <strong class="stat-value" id="statRevenue"></strong>
            <span class="muted small" id="statMonth"></span>
        </div>
    </div>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="todayTransfers"></h2>
            <a class="btn btn-ghost btn-sm" id="todayAll" href="{{ route('admin.bookings.index') }}" data-i18n="showAll"></a>
        </div>
        <div id="todayTable"></div>
    </section>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="tomorrowTransfers"></h2>
            <a class="btn btn-ghost btn-sm" id="tomorrowAll" href="{{ route('admin.bookings.index') }}" data-i18n="showAll"></a>
        </div>
        <div id="tomorrowTable"></div>
    </section>
@endsection
