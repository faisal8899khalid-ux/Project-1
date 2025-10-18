<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use App\Models\Room;
use App\Models\Task;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
	public function index(Request $request)
	{
		$user = $request->user();
		$query = Property::query();
		if (!$user->isAdmin()) {
			$query->where('user_id', $user->id);
		}
		$properties = $query->latest()->paginate(15);
		return view('properties.index', compact('properties'));
	}

	public function create()
	{
		return view('properties.create');
	}

	public function store(PropertyRequest $request)
	{
		$data = $request->validated();
		$data['user_id'] = $request->user()->isAdmin() && $request->filled('user_id')
			? (int) $request->input('user_id')
			: $request->user()->id;
		$property = Property::create($data);

		if ($request->boolean('use_defaults')) {
			$defaultRooms = Room::where('is_default', true)->whereNull('property_id')->get();
			foreach ($defaultRooms as $dr) {
				$room = Room::create(['property_id'=>$property->id,'name'=>$dr->name,'is_default'=>true]);
				Task::where('is_default', true)->whereNull('property_id')->where(function($q) use ($dr){
					$q->whereNull('room_id')->orWhere('room_id',$dr->id);
				})->get()->each(function($dt) use ($property,$room){
					Task::create([
						'property_id' => $property->id,
						'room_id' => $room->id,
						'task_name' => $dt->task_name,
						'description' => $dt->description,
						'is_default' => false,
						'active' => true,
					]);
				});
			}
		}

		return redirect()->route('properties.index')->with('status','Property created');
	}

	public function show(Request $request, Property $property)
	{
		$this->authorizeView($request->user(), $property);
		return view('properties.show', compact('property'));
	}

	public function edit(Request $request, Property $property)
	{
		$this->authorizeView($request->user(), $property);
		return view('properties.edit', compact('property'));
	}

	public function update(PropertyRequest $request, Property $property)
	{
		$this->authorizeView($request->user(), $property);
		$property->update($request->validated());
		return redirect()->route('properties.index')->with('status','Property updated');
	}

	public function destroy(Request $request, Property $property)
	{
		$this->authorizeView($request->user(), $property);
		$property->delete();
		return redirect()->route('properties.index')->with('status','Property deleted');
	}

	private function authorizeView($user, Property $property): void
	{
		if ($user->isAdmin()) {
			return;
		}
		abort_unless($property->user_id === $user->id, 403);
	}
}
