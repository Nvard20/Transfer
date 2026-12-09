@extends('layouts.page', ['layout' => 'public', 'page' => 'prices', 'title' => 'pricesTitle', 'nav' => 'prices', 'scripts' => ['pages']])

@section('content')
    <section class="page-head">
        <div class="container">
            <h1 data-i18n="pricesTitle"></h1>
            <p class="lead" data-i18n="pricesLead"></p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="tabs" id="airportTabs"></div>
            <div class="card table-wrap" id="pricesTable"></div>
            <p class="muted small tour-note" id="tourNote" data-i18n="tourHint" hidden></p>

            <ul class="note-list">
                <li data-i18n="priceNote1"></li>
                <li data-i18n="priceNote2"></li>
                <li data-i18n="priceNote3"></li>
            </ul>

            <a class="btn btn-accent" id="bookLink" href="/booking" data-i18n="bookTransfer"></a>
        </div>
    </section>
@endsection
