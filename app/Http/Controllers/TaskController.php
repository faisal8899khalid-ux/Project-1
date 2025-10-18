<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Property;
use App\Models\Room;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
	public function index(Request $request)
	{
		$user = $request->user();
		$query = Task::with(['property','room']);
		if (!$user->isAdmin()) {
			$query->where(function($q) use ($user) {
				$q->whereHas('property', fn($qp) => $qp->where('user_id', $user->id))
				  ->orWhereHas('room.property', fn($qrp) => $qrp->where('user_id', $user->id));
			});
		}
		$tasks = $query->latest()->paginate(15);
		return view('tasks.index', compact('tasks'));
	}

	public function create(Request $request)
	{
		$user = $request->user();
		$properties = $user->isAdmin() ? Property::pluck('name','id') : Property::where('user_id', $user->id)->pluck('name','id');
		$rooms = Room::query();
		if (!$user->isAdmin()) {
			$rooms->whereHas('property', fn($q) => $q->where('user_id', $user->id));
		}
		$rooms = $rooms->pluck('name','id');
		return view('tasks.create', compact('properties','rooms'));
	}

	public function store(TaskRequest $request)
	{
		$this->assertBelongs($request->user(), $request->input('property_id'), $request->input('room_id'));
		Task::create($request->validated());
		return redirect()->route('tasks.index')->with('status','Task created');
	}

	public function edit(Request $request, Task $task)
	{
		$this->authorizeTask($request->user(), $task);
		$user = $request->user();
		$properties = $user->isAdmin() ? Property::pluck('name','id') : Property::where('user_id', $user->id)->pluck('name','id');
		$rooms = Room::query();
		if (!$user->isAdmin()) {
			$rooms->whereHas('property', fn($q) => $q->where('user_id', $user->id));
		}
		$rooms = $rooms->pluck('name','id');
		return view('tasks.edit', compact('task','properties','rooms'));
	}

	public function update(TaskRequest $request, Task $task)
	{
		$this->authorizeTask($request->user(), $task);
		$this->assertBelongs($request->user(), $request->input('property_id'), $request->input('room_id'));
		$task->update($request->validated());
		return redirect()->route('tasks.index')->with('status','Task updated');
	}

	public function destroy(Request $request, Task $task)
	{
		$this->authorizeTask($request->user(), $task);
		$task->delete();
		return redirect()->route('tasks.index')->with('status','Task deleted');
	}

	private function authorizeTask($user, Task $task): void
	{
		if ($user->isAdmin()) return;
		$ownerId = $task->property?->user_id ?? $task->room?->property?->user_id;
		abort_unless($ownerId === $user->id, 403);
	}

	private function assertBelongs($user, $propertyId, $roomId): void
	{
		if ($user->isAdmin()) return;
		if ($propertyId) {
			abort_unless(Property::where('id',$propertyId)->where('user_id',$user->id)->exists(), 403);
		}
		if ($roomId) {
			abort_unless(Room::where('id',$roomId)->whereHas('property', fn($q)=>$q->where('user_id',$user->id))->exists(), 403);
		}
	}
}
