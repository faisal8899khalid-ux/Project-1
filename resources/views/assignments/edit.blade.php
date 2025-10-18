@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Edit Assignment</h1>
<form method="post" action="{{ route('assignments.update',$assignment) }}">
	@csrf @method('PUT')
	<div class="mb-3">
		<label class="form-label">Property</label>
		<select name="property_id" class="form-select">
			@foreach($properties as $id=>$name)
				<option value="{{ $id }}" @selected($id==$assignment->property_id)>{{ $name }}</option>
			@endforeach
		</select>
	</div>
	<div class="mb-3">
		<label class="form-label">Housekeeper</label>
		<select name="housekeeper_id" class="form-select">
			@foreach($housekeepers as $id=>$name)
				<option value="{{ $id }}" @selected($id==$assignment->housekeeper_id)>{{ $name }}</option>
			@endforeach
		</select>
	</div>
	<div class="mb-3">
		<label class="form-label">Date</label>
		<input type="date" class="form-control" name="date" value="{{ $assignment->date->toDateString() }}">
	</div>
	<button class="btn btn-primary">Update</button>
	<a href="{{ route('assignments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
