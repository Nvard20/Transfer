@extends('layouts.page', ['layout' => 'admin', 'page' => 'vehicles', 'title' => 'vehicleTypes', 'nav' => 'vehicles', 'scripts' => ['pages']])

@section('content')
    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="vehicleTypes"></h2>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.vehicles.create') }}">+ <span data-i18n="addVehicle"></span></a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th data-i18n="name"></th>
                        <th class="num" data-i18n="passengers"></th>
                        <th class="num" data-i18n="luggage"></th>
                        <th class="num" data-i18n="priceFactor"></th>
                        <th data-i18n="status"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="vehiclesBody"></tbody>
            </table>
        </div>
    </section>
@endsection
