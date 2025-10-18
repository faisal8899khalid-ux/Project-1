<div class="d-flex align-items-center justify-content-between mb-3">
	<div>
		<h1 class="h4 mb-0">{{ $title ?? '' }}</h1>
		@if(!empty($subtitle))
			<div class="text-muted small">{{ $subtitle }}</div>
		@endif
	</div>
	<div class="d-flex gap-2">
		{{ $actions ?? '' }}
	</div>
</div>

