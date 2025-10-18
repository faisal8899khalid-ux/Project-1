<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
	public function index(Request $request)
	{
		$user = $request->user();
		$query = Room::with('property');
		if (!$user->isAdmin()) {
			$query->whereHas('property', fn($q) => $q->where('user_id', $user->id));
		}
		$rooms = $query->latest()->paginate(15);
		return view('rooms.index', compact('rooms'));
	}

	public function create(Request $request)
	{
		$properties = $this->propertiesForUser($request->user());
		return view('rooms.create', compact('properties'));
	}

	public function store(RoomRequest $request)
	{
		$this->assertPropertyOwned($request->user(), (int) $request->input('property_id'));
		Room::create($request->validated());
		return redirect()->route('rooms.index')->with('status','Room created');
	}

	public function edit(Request $request, Room $room)
	{
		$this->authorizeRoom($request->user(), $room);
		$properties = $this->propertiesForUser($request->user());
		return view('rooms.edit', compact('room','properties'));
	}

	public function update(RoomRequest $request, Room $room)
	{
		$this->authorizeRoom($request->user(), $room);
		$this->assertPropertyOwned($request->user(), (int) $request->input('property_id'));
		$room->update($request->validated());
		return redirect()->route('rooms.index')->with('status','Room updated');
	}

	public function destroy(Request $request, Room $room)
	{
		$this->authorizeRoom($request->user(), $room);
		$room->delete();
		return redirect()->route('rooms.index')->with('status','Room deleted');
	}

	private function propertiesForUser($user)
	{
		return $user->isAdmin()
			? Property::query()->pluck('name','id')
			: Property::where('user_id', $user->id)->pluck('name','id');
	}

	private function authorizeRoom($user, Room $room): void
	{
		if ($user->isAdmin()) return;
		abort_unless($room->property->user_id === $user->id, 403);
	}

	private function assertPropertyOwned($user, int $propertyId): void
	{
		if ($user->isAdmin()) return;
		abort_unless(Property::where('id', $propertyId)->where('user_id', $user->id)->exists(), 403);
	}
}
