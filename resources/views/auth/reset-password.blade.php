@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'resetPassword', 'nav' => 'login', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <form class="card form-card" method="post" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <h1 data-i18n="resetPassword"></h1>
                @include('partials.errors')
                <div class="field">
                    <label for="email" data-i18n="email"></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username">
                </div>
                <div class="field">
                    <label for="password" data-i18n="newPassword"></label>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="password_confirmation" data-i18n="confirmPassword"></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block" data-i18n="resetPassword"></button>
            </form>
        </div>
    </section>
@endsection
