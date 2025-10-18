@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">Rooms</h1>
	<a href="{{ route('rooms.create') }}" class="btn btn-primary">Add Room</a>
</div>
<table class="table table-striped">
	<thead><tr><th>Property</th><th>Name</th><th>Default</th><th></th></tr></thead>
	<tbody>
	@foreach($rooms as $r)
		<tr>
			<td>{{ $r->property->name }}</td>
			<td>{{ $r->name }}</td>
			<td>{{ $r->is_default ? 'Yes' : 'No' }}</td>
			<td class="text-end">
				<a class="btn btn-sm btn-outline-secondary" href="{{ route('rooms.edit',$r) }}">Edit</a>
				<form action="{{ route('rooms.destroy',$r) }}" method="post" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
			</td>
		</tr>
	@endforeach
	</tbody>
</table>
{{ $rooms->links() }}
@endsection
