@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'forgotPassword', 'nav' => 'login', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <form class="card form-card" method="post" action="{{ route('password.email') }}">
                @csrf
                <h1 data-i18n="forgotPassword"></h1>
                <p class="muted" data-i18n="forgotPasswordLead"></p>
                @if (session('status'))
                    <div class="alert alert-info">{{ session('status') }}</div>
                @endif
                @include('partials.errors')
                <div class="field">
                    <label for="email" data-i18n="email"></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary btn-block" data-i18n="sendResetLink"></button>
                <p class="center small"><a href="{{ route('login') }}" data-i18n="login"></a></p>
            </form>
        </div>
    </section>
@endsection
