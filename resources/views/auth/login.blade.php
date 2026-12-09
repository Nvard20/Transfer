@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'login', 'nav' => 'login', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <form class="card form-card" method="post" action="{{ route('login') }}">
                @csrf
                <h1 data-i18n="login"></h1>
                @if (session('url.intended') && str_contains(session('url.intended'), '/booking'))
                    <div class="alert alert-info" data-i18n="loginToBook"></div>
                @endif
                @include('partials.errors')
                <div class="field">
                    <label for="email" data-i18n="email"></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                <div class="field">
                    <label for="password" data-i18n="password"></label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1">
                    <span data-i18n="rememberMe"></span>
                </label>
                <button type="submit" class="btn btn-primary btn-block" data-i18n="login"></button>
                <p class="center small">
                    <a href="{{ route('password.request') }}" data-i18n="forgotPassword"></a>
                </p>
                <p class="center small">
                    <span data-i18n="noAccount"></span>
                    <a href="{{ route('register') }}" data-i18n="register"></a>
                </p>
            </form>
        </div>
    </section>
@endsection
