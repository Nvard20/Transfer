<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;

class UserManagementTest extends AppTestCase
{
    public function test_sign_up_always_makes_a_customer(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'super_admin',
            'hotel_id' => 1,
            'is_active' => 1,
        ]);

        $user = User::where('email', 'sneaky@example.com')->firstOrFail();
        $this->assertSame(Role::Customer, $user->role);
        $this->assertNull($user->hotel_id);
    }

    public function test_super_admin_creates_staff_users(): void
    {
        $this->actingAs($this->user(Role::SuperAdmin))->post('/admin/users', [
            'name' => 'New Driver',
            'email' => 'driver.new@example.com',
            'password' => 'password',
            'role' => 'driver',
            'is_active' => 1,
        ])->assertRedirect('/admin/users');

        $this->assertSame(Role::Driver, User::where('email', 'driver.new@example.com')->firstOrFail()->role);
    }

    public function test_partner_user_needs_a_hotel(): void
    {
        $this->actingAs($this->user(Role::SuperAdmin))->post('/admin/users', [
            'name' => 'Hotel Desk', 'email' => 'desk@example.com', 'password' => 'password', 'role' => 'partner',
        ])->assertSessionHasErrors('hotel_id');
    }

    public function test_super_admin_role_can_not_be_given_from_the_panel(): void
    {
        $superAdmin = $this->user(Role::SuperAdmin);
        $admin = $this->user(Role::Admin);

        $this->actingAs($superAdmin)->post('/admin/users', [
            'name' => 'X', 'email' => 'x@example.com', 'password' => 'password', 'role' => 'super_admin',
        ])->assertSessionHasErrors('role');

        $this->actingAs($superAdmin)->put("/admin/users/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'super_admin', 'is_active' => 1,
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'x@example.com']);
        $this->assertSame(Role::Admin, $admin->fresh()->role);
    }

    public function test_super_admin_accounts_can_not_be_edited_from_the_panel(): void
    {
        $superAdmin = $this->user(Role::SuperAdmin);
        $other = $this->user(Role::SuperAdmin);

        $this->actingAs($superAdmin)->get("/admin/users/{$other->id}/edit")->assertForbidden();
        $this->actingAs($superAdmin)->put("/admin/users/{$other->id}", [
            'name' => 'Changed', 'email' => $other->email, 'role' => 'customer',
        ])->assertForbidden();
        $this->assertSame(Role::SuperAdmin, $other->fresh()->role);
    }

    public function test_admin_can_not_manage_users_or_prices(): void
    {
        $admin = $this->user(Role::Admin);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'X', 'email' => 'x@example.com', 'password' => 'password', 'role' => 'admin',
        ])->assertForbidden();
        $this->actingAs($admin)->put('/admin/tariffs', [
            'airport_id' => 1, 'zone_id' => 1, 'vehicle_id' => 1, 'price' => 1,
        ])->assertForbidden();
    }

    public function test_super_admin_changes_a_price_and_new_bookings_use_it(): void
    {
        $this->actingAs($this->user(Role::SuperAdmin))->put('/admin/tariffs', [
            'airport_id' => 1, 'zone_id' => 1, 'vehicle_id' => 1, 'price' => 7500,
        ])->assertRedirect();

        $this->actingAs($this->user(Role::Customer))->post('/bookings', $this->bookingForm());
        $this->assertSame(7500, \App\Models\Booking::firstOrFail()->price);
    }

    public function test_a_trip_without_a_price_can_not_be_booked(): void
    {
        $this->actingAs($this->user(Role::SuperAdmin))->put('/admin/tariffs', [
            'airport_id' => 1, 'zone_id' => 1, 'vehicle_id' => 1, 'price' => 0,
        ]);

        $this->actingAs($this->user(Role::Customer))->post('/bookings', $this->bookingForm())
            ->assertSessionHasErrors('VehicleTypeId');
    }
}
