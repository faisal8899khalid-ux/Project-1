@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Edit Room</h1>
<form method="post" action="{{ route('rooms.update',$room) }}">
	@csrf @method('PUT')
	<div class="mb-3">
		<label class="form-label">Property</label>
		<select name="property_id" class="form-select">
			@foreach($properties as $id=>$name)
				<option value="{{ $id }}" @selected($id==$room->property_id)>{{ $name }}</option>
			@endforeach
		</select>
	</div>
	<div class="mb-3">
		<label class="form-label">Name</label>
		<input class="form-control" name="name" value="{{ old('name',$room->name) }}" required>
	</div>
	<div class="form-check mb-3">
		<input class="form-check-input" type="checkbox" name="is_default" value="1" id="df" @checked($room->is_default)>
		<label class="form-check-label" for="df">Is default</label>
	</div>
	<button class="btn btn-primary">Update</button>
	<a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
