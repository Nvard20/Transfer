<?php

namespace App\Enums;

/** Values match the frontend (status_New, badge-new, ...) */
enum BookingStatus: string
{
    case New = 'New';
    case Confirmed = 'Confirmed';
    case InProgress = 'InProgress';
    case Completed = 'Completed';
    case Cancelled = 'Cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** The customer can still cancel */
    public function isOpen(): bool
    {
        return $this === self::New || $this === self::Confirmed;
    }
}
