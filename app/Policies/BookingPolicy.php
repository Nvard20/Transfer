<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isStaff()
            || $booking->user_id === $user->id
            || ($user->role === Role::Driver && $booking->driver_id === $user->id)
            || ($user->role === Role::Partner && $user->hotel_id && $booking->hotel_id === $user->hotel_id && $booking->source === 'Partner');
    }

    /** The customer who made the booking can cancel it while it is New or Confirmed */
    public function cancel(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id && $booking->status->isOpen();
    }

    /** Only the customer who made a card booking pays for it online */
    public function pay(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id && $booking->awaitsPayment();
    }

    /** Admin panel changes: status, driver, car plate, note */
    public function update(User $user, Booking $booking): bool
    {
        return $user->isStaff();
    }

    /** A driver moves only their own trips forward */
    public function drive(User $user, Booking $booking): bool
    {
        return $user->role === Role::Driver && $booking->driver_id === $user->id;
    }
}
