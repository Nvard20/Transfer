@extends('layouts.page', ['layout' => 'admin', 'page' => 'hotels', 'title' => 'hotels', 'nav' => 'hotels', 'scripts' => ['pages']])

@section('content')
    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="hotels"></h2>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.hotels.create') }}">+ <span data-i18n="addHotel"></span></a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th data-i18n="name"></th>
                        <th data-i18n="zone"></th>
                        <th data-i18n="address"></th>
                        <th data-i18n="stars"></th>
                        <th data-i18n="partner"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="hotelsBody"></tbody>
            </table>
        </div>
    </section>
@endsection
