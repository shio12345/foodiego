<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_KITCHEN => redirect()->route('kitchen.index'),
            User::ROLE_RIDER => redirect()->route('rider.index'),
            default => redirect()->route('home'),
        };
    }
}
