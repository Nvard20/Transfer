{{--
    One layout for every page. The header/footer or the panel sidebar are drawn by app.js.
    Use: @extends('layouts.page', ['layout' => 'public', 'page' => 'home', 'title' => 'homeTitle', 'nav' => null, 'scripts' => ['pages']])
      layout  : public | admin | partner | driver
      page    : name of the renderer in pages.js (body data-page)
      scripts : extra scripts after app.js: mappicker, booking, pages
--}}
@php
    $layout = $layout ?? 'public';
    $scripts = $scripts ?? ['pages'];
    $v = fn (string $file) => asset($file).'?v='.@filemtime(public_path($file));
    $errorsList = $errors->any() ? $errors->all() : [];
    $serverData['csrf'] = csrf_token();
    $serverData['flash'] = session('status');
    $serverData['errors'] = $errorsList;
    $serverData['old'] = session()->getOldInput() ? collect(session()->getOldInput())->except(['_token', '_method', 'password', 'password_confirmation'])->all() : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Arev Transfer</title>
    <link rel="stylesheet" href="{{ $v('assets/css/site.css') }}">
    @if ($layout !== 'public')
        <link rel="stylesheet" href="{{ $v('assets/css/panel.css') }}">
    @endif
    <link rel="stylesheet" href="{{ $v('assets/css/app.css') }}">
</head>
<body data-layout="{{ $layout }}" data-page="{{ $page ?? '' }}" data-title="{{ $title ?? '' }}" data-nav="{{ $nav ?? '' }}">
    <main>
        @yield('content')
    </main>

    <script src="{{ $v('assets/js/i18n.js') }}"></script>
    <script src="{{ $v('assets/js/i18n-app.js') }}"></script>
    <script>window.ServerData = @json($serverData);</script>
    <script src="{{ $v('assets/js/data.js') }}"></script>
    <script src="{{ $v('assets/js/app.js') }}"></script>
    @foreach ($scripts as $script)
        <script src="{{ $v('assets/js/'.$script.'.js') }}"></script>
    @endforeach
</body>
</html>
