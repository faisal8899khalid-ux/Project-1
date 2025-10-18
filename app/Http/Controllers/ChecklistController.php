<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChecklistRequest;
use App\Models\Assignment;
use App\Models\Checklist;
use App\Models\Property;
use App\Models\ActivityLog;
use App\Services\ImageStampService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChecklistController extends Controller
{
	public function index(Request $request)
	{
		$user = $request->user();
		// Housekeeper sees assigned properties for today; Admin/Owner see all
		if ($user->isHousekeeper()) {
			$todayAssignments = Assignment::with('property')
				->where('housekeeper_id', $user->id)
				->whereDate('date', now()->toDateString())
				->get();
			return view('checklists.index', [
				'assignments' => $todayAssignments,
			]);
		}
		$properties = $user->isAdmin() ? Property::all() : Property::where('user_id',$user->id)->get();
		return view('checklists.index', compact('properties'));
	}

	public function show(Request $request, Checklist $checklist)
	{
		$this->authorizeChecklist($request->user(), $checklist);
		$images = $checklist->image_path ? json_decode($checklist->image_path, true) : [];
		return view('checklists.show', compact('checklist','images'));
	}

	public function store(ChecklistRequest $request)
	{
		return $this->saveChecklist($request, new Checklist());
	}

	public function update(ChecklistRequest $request, Checklist $checklist)
	{
		$this->authorizeChecklist($request->user(), $checklist);
		return $this->saveChecklist($request, $checklist);
	}

	private function saveChecklist(ChecklistRequest $request, Checklist $checklist)
	{
		$user = $request->user();
		$validated = $request->validated();
		// Simulate GPS proximity (server-side flag)
		if (!$request->boolean('gps_confirmed')) {
			$validated['gps_confirmed'] = true;
		}
		$validated['user_id'] = $checklist->exists ? $checklist->user_id : $user->id;

		$existingImages = $checklist->image_path ? json_decode($checklist->image_path, true) : [];
		$newPaths = [];
		if ($request->hasFile('photos')) {
			$stamper = new ImageStampService();
			foreach ($request->file('photos') as $photo) {
				$path = $photo->store('uploads', 'public');
				$abs = Storage::disk('public')->path($path);
				$stamped = str_replace('/uploads/', '/uploads/stamped_', '/'.$path);
				$destAbs = Storage::disk('public')->path(ltrim($stamped,'/'));
				@mkdir(dirname($destAbs), 0777, true);
				$stamper->stampTimestamp($abs, $destAbs);
				$newPaths[] = Storage::disk('public')->url(ltrim($stamped,'/'));
			}
		}
		$allImages = array_values(array_unique(array_merge($existingImages, $newPaths)));
		$validated['image_path'] = json_encode($allImages);

		// Autosave support: allow partial update without ending checklist
		if ($request->boolean('checked_off')) {
			$validated['end_time'] = now();
		} else {
			$validated['start_time'] = $validated['start_time'] ?? now();
		}

		DB::transaction(function () use ($checklist, $validated, $user) {
			$checklist->fill($validated);
			$checklist->save();
			ActivityLog::create([
				'user_id' => $user->id,
				'action' => 'checklist.saved',
				'details' => json_encode([
					'checklist_id' => $checklist->id,
					'checked_off' => $checklist->checked_off,
					'images' => json_decode($checklist->image_path, true),
				]),
			]);
		});

		return redirect()->route('checklists.show', $checklist)->with('status', 'Checklist saved');
	}

	private function authorizeChecklist($user, Checklist $checklist): void
	{
		if ($user->isAdmin()) return;
		if ($user->isOwner()) {
			abort_unless($checklist->property->user_id === $user->id, 403);
			return;
		}
		// Housekeeper must own the checklist
		abort_unless($checklist->user_id === $user->id, 403);
	}
}
