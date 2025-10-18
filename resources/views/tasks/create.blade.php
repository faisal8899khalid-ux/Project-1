@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Add Task</h1>
<form method="post" action="{{ route('tasks.store') }}">
	@csrf
	<div class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Property (optional)</label>
			<select name="property_id" class="form-select">
				<option value="">—</option>
				@foreach($properties as $id=>$name)
					<option value="{{ $id }}">{{ $name }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-6">
			<label class="form-label">Room (optional)</label>
			<select name="room_id" class="form-select">
				<option value="">—</option>
				@foreach($rooms as $id=>$name)
					<option value="{{ $id }}">{{ $name }}</option>
				@endforeach
			</select>
		</div>
	</div>
	<div class="mb-3 mt-3">
		<label class="form-label">Task Name</label>
		<input class="form-control" name="task_name" value="{{ old('task_name') }}" required>
	</div>
	<div class="mb-3">
		<label class="form-label">Description</label>
		<textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
	</div>
	<div class="form-check mb-3">
		<input class="form-check-input" type="checkbox" name="active" value="1" id="act" checked>
		<label class="form-check-label" for="act">Active</label>
	</div>
	<button class="btn btn-primary">Save</button>
	<a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
