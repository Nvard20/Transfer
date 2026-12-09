<?php

namespace Tests\Feature;

use App\Enums\Role;
use PHPUnit\Framework\Attributes\DataProvider;

class RoleAccessTest extends AppTestCase
{
    public static function panels(): array
    {
        // url => roles that may open it
        return [
            'admin dashboard' => ['/admin', [Role::SuperAdmin, Role::Admin]],
            'admin bookings' => ['/admin/bookings', [Role::SuperAdmin, Role::Admin]],
            'zones' => ['/admin/zones', [Role::SuperAdmin]],
            'tariffs' => ['/admin/tariffs', [Role::SuperAdmin]],
            'vehicles' => ['/admin/vehicles', [Role::SuperAdmin]],
            'hotels' => ['/admin/hotels', [Role::SuperAdmin]],
            'tours' => ['/admin/tours', [Role::SuperAdmin]],
            'users' => ['/admin/users', [Role::SuperAdmin]],
            'driver' => ['/driver', [Role::Driver]],
            'partner' => ['/partner', [Role::Partner]],
        ];
    }

    #[DataProvider('panels')]
    public function test_each_panel_opens_only_for_its_roles(string $url, array $allowed): void
    {
        foreach (Role::cases() as $role) {
            $user = $this->user($role, $role === Role::Partner ? 1 : null);
            $response = $this->actingAs($user)->get($url);

            in_array($role, $allowed, true)
                ? $response->assertOk()
                : $response->assertForbidden();
        }
    }

    #[DataProvider('panels')]
    public function test_guests_are_sent_to_login(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    public function test_after_login_each_role_lands_on_its_page(): void
    {
        $homes = [
            'super_admin' => '/admin', 'admin' => '/admin', 'driver' => '/driver',
            'partner' => '/partner', 'customer' => '/account',
        ];
        foreach (Role::cases() as $role) {
            $user = $this->user($role, $role === Role::Partner ? 1 : null);
            $this->actingAs($user)->get('/dashboard')->assertRedirect($homes[$role->value]);
        }
    }

    public function test_a_disabled_account_cannot_log_in(): void
    {
        $user = $this->user(Role::Admin);
        $user->forceFill(['is_active' => false])->save();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertGuest();
    }

    public function test_a_disabled_account_is_signed_out_on_the_next_request(): void
    {
        $user = $this->user(Role::Admin);
        $this->actingAs($user)->get('/admin')->assertOk();

        $user->forceFill(['is_active' => false])->save();

        $this->actingAs($user)->get('/admin')->assertRedirect('/login');
        $this->assertGuest();
    }
}
