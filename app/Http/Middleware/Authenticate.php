<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
	protected function redirectTo(Request $request): ?string
	{
		if (! $request->expectsJson()) {
			// Redirect based on role if available
			$user = $request->user();
			if ($user) {
				if ($user->role === 'admin') {
					return route('dashboard.admin');
				}
				if ($user->role === 'owner') {
					return route('dashboard.owner');
				}
				if ($user->role === 'housekeeper') {
					return route('dashboard.housekeeper');
				}
			}
			return route('login');
		}
		return null;
	}
}
