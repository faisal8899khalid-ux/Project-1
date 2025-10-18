@extends('layouts.app')
@section('content')
<h1 class="h4 mb-3">Activity Logs</h1>
<table class="table table-striped">
	<thead><tr><th>When</th><th>User</th><th>Action</th><th>Details</th></tr></thead>
	<tbody>
	@foreach($logs as $log)
		<tr>
			<td>{{ $log->created_at }}</td>
			<td>{{ $log->user->name }}</td>
			<td>{{ $log->action }}</td>
			<td><code class="small">{{ Str::limit($log->details, 120) }}</code></td>
		</tr>
	@endforeach
	</tbody>
</table>
{{ $logs->links() }}
@endsection
