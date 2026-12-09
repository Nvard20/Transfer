@extends('layouts.page', ['layout' => 'admin', 'page' => 'adminForm', 'title' => 'users', 'nav' => 'users', 'scripts' => ['pages']])

@section('content')
    <div class="tabs">
        <a class="tab {{ $role ? '' : 'active' }}" href="{{ route('admin.users.index') }}" data-i18n="allRoles"></a>
        @foreach (\App\Enums\Role::cases() as $r)
            <a class="tab {{ $role === $r->value ? 'active' : '' }}" href="{{ route('admin.users.index', ['role' => $r->value]) }}" data-i18n="role_{{ $r->value }}"></a>
        @endforeach
    </div>

    <section class="card panel-card">
        <div class="panel-card-head">
            <h2 data-i18n="users"></h2>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.users.create') }}">+ <span data-i18n="addUser"></span></a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th data-i18n="name"></th>
                        <th data-i18n="email"></th>
                        <th data-i18n="role"></th>
                        <th data-i18n="hotel"></th>
                        <th data-i18n="status"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong>@if ($u->phone)<br><small class="muted">{{ $u->phone }}</small>@endif</td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge badge-role" data-i18n="role_{{ $u->role->value }}"></span></td>
                            <td>{{ $u->hotel?->name ?? '—' }}</td>
                            <td><span class="badge {{ $u->is_active ? 'badge-confirmed' : 'badge-cancelled' }}" data-i18n="{{ $u->is_active ? 'active' : 'inactive' }}"></span></td>
                            <td class="actions">
                                @unless ($u->isSuperAdmin())
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.edit', $u) }}" data-i18n="edit"></a>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty" data-i18n="noUsers"></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links('partials.pagination') }}
    </section>
@endsection
