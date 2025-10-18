@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Add Room</h1>
<form method="post" action="{{ route('rooms.store') }}">
	@csrf
	<div class="mb-3">
		<label class="form-label">Property</label>
		<select name="property_id" class="form-select">
			@foreach($properties as $id=>$name)
				<option value="{{ $id }}">{{ $name }}</option>
			@endforeach
		</select>
	</div>
	<div class="mb-3">
		<label class="form-label">Name</label>
		<input class="form-control" name="name" value="{{ old('name') }}" required>
	</div>
	<div class="form-check mb-3">
		<input class="form-check-input" type="checkbox" name="is_default" value="1" id="df">
		<label class="form-check-label" for="df">Is default</label>
	</div>
	<button class="btn btn-primary">Save</button>
	<a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
