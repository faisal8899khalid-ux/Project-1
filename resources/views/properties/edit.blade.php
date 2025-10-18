@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Edit Property</h1>
<form method="post" action="{{ route('properties.update',$property) }}">
	@csrf @method('PUT')
	<div class="mb-3">
		<label class="form-label">Name</label>
		<input class="form-control" name="name" value="{{ old('name',$property->name) }}" required>
	</div>
	<div class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Beds</label>
			<input type="number" class="form-control" name="beds" value="{{ old('beds',$property->beds) }}" min="0">
		</div>
		<div class="col-md-6">
			<label class="form-label">Baths</label>
			<input type="number" class="form-control" name="baths" value="{{ old('baths',$property->baths) }}" min="0">
		</div>
	</div>
	<button class="btn btn-primary">Update</button>
	<a href="{{ route('properties.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
