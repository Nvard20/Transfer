@extends('layouts.page', ['layout' => 'admin', 'page' => 'zones', 'title' => 'zones', 'nav' => 'zones', 'scripts' => ['pages']])

@section('content')
    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="zonesList"></h2>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.zones.create') }}">+ <span data-i18n="addZone"></span></a>
        </div>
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
                <tbody id="zonesBody"></tbody>
            </table>
        </div>
    </section>
@endsection
