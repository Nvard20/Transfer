@extends('layouts.page', ['layout' => 'admin', 'page' => 'adminForm', 'title' => $tour->exists ? 'editTour' : 'addTour', 'nav' => 'tours', 'scripts' => ['pages']])

@section('content')
    <a class="link-back" href="{{ route('admin.tours.index') }}">← <span data-i18n="tours"></span></a>

    <form class="card form-card form-narrow" method="post"
          action="{{ $tour->exists ? route('admin.tours.update', $tour) : route('admin.tours.store') }}">
        @csrf
        @if ($tour->exists) @method('PUT') @endif
        <h2 data-i18n="{{ $tour->exists ? 'editTour' : 'addTour' }}"></h2>
        @include('partials.errors')
        <div class="form-grid">
            @include('admin.partials.translated-fields', ['values' => $tour->name ?? []])
        </div>
        <label class="checkbox">
            <input type="checkbox" name="active" value="1" @checked(old('active', $tour->active))>
            <span data-i18n="active"></span>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="{{ route('admin.tours.index') }}" data-i18n="cancel"></a>
            <button type="submit" class="btn btn-primary" data-i18n="save"></button>
        </div>
    </form>
@endsection
