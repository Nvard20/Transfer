@extends('layouts.page', ['layout' => 'admin', 'page' => 'toursList', 'title' => 'tours', 'nav' => 'tours', 'scripts' => ['pages']])

@section('content')
    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="tours"></h2>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.tours.create') }}">+ <span data-i18n="addTour"></span></a>
        </div>
        <p class="muted small" data-i18n="tourPricesHint"></p>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-i18n="name"></th>
                        <th data-i18n="status"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="toursBody"></tbody>
            </table>
        </div>
    </section>
@endsection
