<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
	public function index(Request $request)
	{
		abort_unless($request->user()->isAdmin(), 403);
		$logs = ActivityLog::with('user')->latest()->paginate(50);
		return view('activity.index', compact('logs'));
	}
}
