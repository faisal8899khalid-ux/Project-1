@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Add Property</h1>
<form method="post" action="{{ route('properties.store') }}">
	@csrf
	<div class="mb-3">
		<label class="form-label">Name</label>
		<input class="form-control" name="name" value="{{ old('name') }}" required>
	</div>
	<div class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Beds</label>
			<input type="number" class="form-control" name="beds" value="{{ old('beds',0) }}" min="0">
		</div>
		<div class="col-md-6">
			<label class="form-label">Baths</label>
			<input type="number" class="form-control" name="baths" value="{{ old('baths',0) }}" min="0">
		</div>
	</div>
	<div class="form-check my-3">
		<input class="form-check-input" type="checkbox" name="use_defaults" value="1" id="defaults" checked>
		<label class="form-check-label" for="defaults">Create default rooms and tasks</label>
	</div>
	<button class="btn btn-primary">Save</button>
	<a href="{{ route('properties.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
