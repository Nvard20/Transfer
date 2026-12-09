<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/** "My bookings" for a signed-in customer */
class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()->orderByDesc('pickup_at')->get();

        return $this->page('account.index', [], $bookings);
    }
}
