<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignmentRequest;
use App\Models\Assignment;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
	public function index(Request $request)
	{
		$user = $request->user();
		$query = Assignment::with(['property','housekeeper']);
		if (!$user->isAdmin()) {
			$query->whereHas('property', fn($q)=>$q->where('user_id',$user->id));
		}
		$assignments = $query->latest('date')->paginate(20);
		return view('assignments.index', compact('assignments'));
	}

	public function calendar(Request $request)
	{
		$user = $request->user();
		$query = Assignment::with(['property','housekeeper']);
		if ($user->isHousekeeper()) {
			$query->where('housekeeper_id', $user->id);
		} elseif (!$user->isAdmin()) {
			$query->whereHas('property', fn($q)=>$q->where('user_id',$user->id));
		}
        $start = now()->startOfMonth();
        if ($request->filled('month')) {
            $month = (string) $request->input('month'); // expected format: YYYY-MM
            // Safely build first day of month
            $start = \Carbon\Carbon::createFromFormat('Y-m-d', $month.'-01');
        }
		$end = (clone $start)->endOfMonth();
		$range = $query->whereBetween('date', [$start->toDateString(), $end->toDateString()])->get();
		$events = [];
		foreach ($range as $a) {
			$events[$a->date->toDateString()][] = [
				'property' => $a->property->name,
				'housekeeper' => $a->housekeeper->name,
			];
		}
		return view('assignments.calendar', compact('events'));
	}

	public function create(Request $request)
	{
		$user = $request->user();
		$properties = $user->isAdmin() ? Property::pluck('name','id') : Property::where('user_id',$user->id)->pluck('name','id');
		$housekeepers = User::where('role','housekeeper')->pluck('name','id');
		return view('assignments.create', compact('properties','housekeepers'));
	}

	public function store(AssignmentRequest $request)
	{
		$this->assertPropertyOwned($request->user(), (int) $request->input('property_id'));
		Assignment::create($request->validated());
		return redirect()->route('assignments.index')->with('status','Assignment created');
	}

	public function edit(Request $request, Assignment $assignment)
	{
		$this->authorizeAssignment($request->user(), $assignment);
		$user = $request->user();
		$properties = $user->isAdmin() ? Property::pluck('name','id') : Property::where('user_id',$user->id)->pluck('name','id');
		$housekeepers = User::where('role','housekeeper')->pluck('name','id');
		return view('assignments.edit', compact('assignment','properties','housekeepers'));
	}

	public function update(AssignmentRequest $request, Assignment $assignment)
	{
		$this->authorizeAssignment($request->user(), $assignment);
		$this->assertPropertyOwned($request->user(), (int) $request->input('property_id'));
		$assignment->update($request->validated());
		return redirect()->route('assignments.index')->with('status','Assignment updated');
	}

	public function destroy(Request $request, Assignment $assignment)
	{
		$this->authorizeAssignment($request->user(), $assignment);
		$assignment->delete();
		return redirect()->route('assignments.index')->with('status','Assignment deleted');
	}

	private function authorizeAssignment($user, Assignment $assignment): void
	{
		if ($user->isAdmin()) return;
		abort_unless($assignment->property->user_id === $user->id, 403);
	}

	private function assertPropertyOwned($user, int $propertyId): void
	{
		if ($user->isAdmin()) return;
		abort_unless(Property::where('id',$propertyId)->where('user_id',$user->id)->exists(), 403);
	}
}
