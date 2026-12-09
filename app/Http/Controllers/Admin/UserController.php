<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Super admin manages admins, drivers, partner hotel users and customers.
 * The super_admin role can not be given or taken here, and super admin accounts can not be edited here:
 * they are managed by hand in the database.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role');
        $users = User::with('hotel')
            ->when(in_array($role, array_column(Role::cases(), 'value'), true), fn ($q) => $q->where('role', $role))
            ->orderBy('role')->orderBy('name')->paginate(50)->withQueryString();

        return $this->page('admin.users.index', ['users' => $users, 'role' => $role]);
    }

    public function create(): View
    {
        $user = new User;
        $user->forceFill(['role' => Role::Admin, 'is_active' => true]);

        return $this->page('admin.users.form', ['user' => $user, 'hotels' => Hotel::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
        ]);
        $user->forceFill($this->roleFields($request, $data) + ['email_verified_at' => now()])->save();

        return redirect()->route('admin.users.index')->with('status', 'demoSaved');
    }

    public function edit(User $user): View
    {
        $this->guardEditable($user);

        return $this->page('admin.users.form', ['user' => $user, 'hotels' => Hotel::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->guardEditable($user);
        $data = $this->validated($request, $user);

        $user->fill(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null]);
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->forceFill($this->roleFields($request, $data))->save();

        return redirect()->route('admin.users.index')->with('status', 'demoSaved');
    }

    private function guardEditable(User $user): void
    {
        abort_if($user->isSuperAdmin(), 403, 'Super admin accounts are managed in the database.');
    }

    private function validated(Request $request, ?User $user): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => [$user ? 'nullable' : 'required', Password::defaults()],
            // super_admin is not in this list on purpose
            'role' => ['required', Rule::in(array_map(fn (Role $r) => $r->value, Role::assignable()))],
            'hotel_id' => ['nullable', 'required_if:role,partner', 'integer', 'exists:hotels,id'],
        ]);
    }

    private function roleFields(Request $request, array $data): array
    {
        $role = Role::from($data['role']);

        return [
            'role' => $role,
            'hotel_id' => $role === Role::Partner ? (int) $data['hotel_id'] : null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
