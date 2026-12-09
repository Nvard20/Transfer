@extends('layouts.page', ['layout' => 'admin', 'page' => 'tariffs', 'title' => 'tariffs', 'nav' => 'tariffs', 'scripts' => ['pages']])

@section('content')
    <div class="tabs" id="airportTabs"></div>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="tariffMatrix"></h2>
        </div>
        <p class="muted small" data-i18n="tariffHint"></p>
        <div class="table-wrap" id="tariffTable"></div>
    </section>
@endsection
