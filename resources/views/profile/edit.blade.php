@extends('layouts.page', ['layout' => 'public', 'page' => 'auth', 'title' => 'profile', 'nav' => 'my', 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm side-stack">
            <a class="link-back" href="{{ route('dashboard') }}">← <span data-i18n="back"></span></a>

            <form class="card form-card" method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <h2 data-i18n="profile"></h2>
                @if ($errors->any() && ! $errors->updatePassword->any() && ! $errors->userDeletion->any())
                    @include('partials.errors')
                @endif
                <div class="field">
                    <label for="name" data-i18n="fullName"></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                </div>
                <div class="field">
                    <label for="email" data-i18n="email"></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                </div>
                <div class="field">
                    <label for="phone" data-i18n="phone"></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel">
                </div>
                <button type="submit" class="btn btn-primary" data-i18n="save"></button>
            </form>

            <form class="card form-card" method="post" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <h2 data-i18n="updatePassword"></h2>
                @if ($errors->updatePassword->any())
                    <div class="alert alert-error">
                        <ul class="error-list">@foreach ($errors->updatePassword->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <div class="field">
                    <label for="current_password" data-i18n="currentPassword"></label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="field">
                    <label for="new_password" data-i18n="newPassword"></label>
                    <input type="password" id="new_password" name="password" autocomplete="new-password" required>
                </div>
                <div class="field">
                    <label for="new_password_confirmation" data-i18n="confirmPassword"></label>
                    <input type="password" id="new_password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-primary" data-i18n="save"></button>
            </form>

            @if ($user->role === \App\Enums\Role::Customer)
                <form class="card form-card" method="post" action="{{ route('profile.destroy') }}" data-confirm="deleteAccountConfirm">
                    @csrf
                    @method('DELETE')
                    <h2 data-i18n="deleteAccount"></h2>
                    <p class="muted small" data-i18n="deleteAccountHint"></p>
                    @if ($errors->userDeletion->any())
                        <div class="alert alert-error">{{ $errors->userDeletion->first() }}</div>
                    @endif
                    <div class="field">
                        <label for="delete_password" data-i18n="password"></label>
                        <input type="password" id="delete_password" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-danger-ghost" data-i18n="deleteAccount"></button>
                </form>
            @endif
        </div>
    </section>
@endsection
