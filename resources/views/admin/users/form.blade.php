@extends('layouts.page', ['layout' => 'admin', 'page' => 'userForm', 'title' => $user->exists ? 'editUser' : 'addUser', 'nav' => 'users', 'scripts' => ['pages']])

@section('content')
    <a class="link-back" href="{{ route('admin.users.index') }}">← <span data-i18n="users"></span></a>

    <form class="card form-card form-narrow" method="post" autocomplete="off"
          action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <h2 data-i18n="{{ $user->exists ? 'editUser' : 'addUser' }}"></h2>
        @include('partials.errors')
        <div class="form-grid">
            <div class="field span-2">
                <label for="name" data-i18n="fullName"></label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
            </div>
            <div class="field">
                <label for="email" data-i18n="email"></label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" required>
            </div>
            <div class="field">
                <label for="phone" data-i18n="phone"></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="40">
            </div>
            <div class="field">
                <label for="role" data-i18n="role"></label>
                <select id="role" name="role" data-role-select>
                    {{-- super_admin is never offered here --}}
                    @foreach (\App\Enums\Role::assignable() as $r)
                        <option value="{{ $r->value }}" @selected(old('role', $user->role?->value) === $r->value) data-i18n="role_{{ $r->value }}"></option>
                    @endforeach
                </select>
            </div>
            <div class="field" data-hotel-field>
                <label for="hotel" data-i18n="hotel"></label>
                <select id="hotel" name="hotel_id">
                    <option value="">—</option>
                    @foreach ($hotels as $h)
                        <option value="{{ $h->id }}" @selected((string) old('hotel_id', $user->hotel_id) === (string) $h->id)>{{ $h->name }}</option>
                    @endforeach
                </select>
                <small class="hint" data-i18n="partnerHotelHint"></small>
            </div>
            <div class="field span-2">
                <label for="password" data-i18n="{{ $user->exists ? 'newPasswordOptional' : 'password' }}"></label>
                <input type="password" id="password" name="password" autocomplete="new-password" @required(! $user->exists)>
            </div>
        </div>
        <label class="checkbox">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
            <span data-i18n="accountActive"></span>
        </label>
        <div class="form-actions">
            <a class="btn btn-ghost" href="{{ route('admin.users.index') }}" data-i18n="cancel"></a>
            <button type="submit" class="btn btn-primary" data-i18n="save"></button>
        </div>
    </form>
@endsection
