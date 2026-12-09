@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'verifyEmail', 'nav' => 'login', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <div class="card form-card">
                <h1 data-i18n="verifyEmail"></h1>
                <p class="muted" data-i18n="verifyEmailLead"></p>
                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-info" data-i18n="verificationSent"></div>
                @endif
                <form method="post" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-block" data-i18n="resendVerification"></button>
                </form>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-block" data-i18n="logout"></button>
                </form>
            </div>
        </div>
    </section>
@endsection
