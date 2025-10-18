@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">Assignments</h1>
	<a href="{{ route('assignments.create') }}" class="btn btn-primary">Add Assignment</a>
</div>
<table class="table table-striped">
	<thead><tr><th>Date</th><th>Property</th><th>Housekeeper</th><th></th></tr></thead>
	<tbody>
	@foreach($assignments as $a)
		<tr>
			<td>{{ $a->date->format('Y-m-d') }}</td>
			<td>{{ $a->property->name }}</td>
			<td>{{ $a->housekeeper->name }}</td>
			<td class="text-end">
				<a class="btn btn-sm btn-outline-secondary" href="{{ route('assignments.edit',$a) }}">Edit</a>
				<form action="{{ route('assignments.destroy',$a) }}" method="post" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
			</td>
		</tr>
	@endforeach
	</tbody>
</table>
{{ $assignments->links() }}
@endsection
