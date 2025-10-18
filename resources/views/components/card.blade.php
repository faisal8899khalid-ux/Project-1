<div class="card shadow-sm mb-3">
	@if(!empty($header))
		<div class="card-header bg-white fw-semibold">{{ $header }}</div>
	@endif
	<div class="card-body">
		{{ $slot }}
	</div>
	@if(!empty($footer))
		<div class="card-footer bg-white">{{ $footer }}</div>
	@endif
</div>

