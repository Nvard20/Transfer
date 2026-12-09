@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'confirmPassword', 'nav' => 'login', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <form class="card form-card" method="post" action="{{ route('password.confirm') }}">
                @csrf
                <h1 data-i18n="confirmPassword"></h1>
                <p class="muted" data-i18n="confirmPasswordLead"></p>
                @include('partials.errors')
                <div class="field">
                    <label for="password" data-i18n="password"></label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block" data-i18n="confirm"></button>
            </form>
        </div>
    </section>
@endsection
