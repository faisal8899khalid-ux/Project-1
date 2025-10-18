@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
	<h1 class="h4 mb-0">Tasks</h1>
	<a href="{{ route('tasks.create') }}" class="btn btn-primary">Add Task</a>
</div>
<table class="table table-striped">
	<thead><tr><th>Property</th><th>Room</th><th>Name</th><th>Active</th><th></th></tr></thead>
	<tbody>
	@foreach($tasks as $t)
		<tr>
			<td>{{ $t->property?->name }}</td>
			<td>{{ $t->room?->name }}</td>
			<td>{{ $t->task_name }}</td>
			<td>{{ $t->active ? 'Yes' : 'No' }}</td>
			<td class="text-end">
				<a class="btn btn-sm btn-outline-secondary" href="{{ route('tasks.edit',$t) }}">Edit</a>
				<form action="{{ route('tasks.destroy',$t) }}" method="post" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
			</td>
		</tr>
	@endforeach
	</tbody>
</table>
{{ $tasks->links() }}
@endsection
