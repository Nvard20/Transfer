<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Driver = 'driver';
    case Partner = 'partner';
    case Customer = 'customer';

    /** Roles a super admin may give from the panel. super_admin is only set by hand in the database. */
    public static function assignable(): array
    {
        return [self::Admin, self::Driver, self::Partner, self::Customer];
    }

    public function isStaff(): bool
    {
        return $this === self::SuperAdmin || $this === self::Admin;
    }

    /** Where the user lands after login */
    public function homeRoute(): string
    {
        return match ($this) {
            self::SuperAdmin, self::Admin => 'admin.dashboard',
            self::Driver => 'driver.index',
            self::Partner => 'partner.index',
            self::Customer => 'account.index',
        };
    }
}
