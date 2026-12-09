@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'register', 'nav' => 'login', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <form class="card form-card" method="post" action="{{ route('register') }}">
                @csrf
                <h1 data-i18n="register"></h1>
                <p class="muted" data-i18n="registerLead"></p>
                @include('partials.errors')
                <div class="field">
                    <label for="name" data-i18n="fullName"></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>
                <div class="field">
                    <label for="email" data-i18n="email"></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                </div>
                <div class="field">
                    <label for="phone" data-i18n="phone"></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" data-i18n-placeholder="phonePlaceholder">
                </div>
                <div class="field">
                    <label for="password" data-i18n="password"></label>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="password_confirmation" data-i18n="confirmPassword"></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block" data-i18n="register"></button>
                <p class="center small">
                    <span data-i18n="haveAccount"></span>
                    <a href="{{ route('login') }}" data-i18n="login"></a>
                </p>
            </form>
        </div>
    </section>
@endsection
