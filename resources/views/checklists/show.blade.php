<x-app-layout>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">Task Checklist</h1>
                        <p class="text-muted mb-0">
                            <i class="bi bi-clock me-1"></i>
                            Autosaves every 5 seconds
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('checklists.index') }}" class="btn btn-outline-modern">
                            <i class="bi bi-arrow-left me-2"></i>
                            Back to Checklists
                        </a>
                    </div>
                </div>
            </div>
        </div>

		<form id="checklist-form" method="post" action="{{ route('checklists.update', $checklist) }}" enctype="multipart/form-data">
			@csrf
			@method('PUT')
			<input type="hidden" name="property_id" value="{{ $checklist->property_id }}">
			<input type="hidden" name="room_id" value="{{ $checklist->room_id }}">
			<input type="hidden" name="task_id" value="{{ $checklist->task_id }}">

            <div class="row g-4">
                <!-- Main Form -->
                <div class="col-lg-8">
                    <!-- Task Information -->
                    <div class="modern-card p-4 mb-4">
                        <h5 class="fw-bold text-dark mb-3">Task Information</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper icon-primary me-3" style="width: 40px; height: 40px;">
                                        <i class="bi bi-building text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Property</small>
                                        <div class="fw-semibold">{{ $checklist->property->name }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper icon-success me-3" style="width: 40px; height: 40px;">
                                        <i class="bi bi-door-closed text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Room</small>
                                        <div class="fw-semibold">{{ $checklist->room->name }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-wrapper icon-warning me-3" style="width: 40px; height: 40px;">
                                        <i class="bi bi-list-check text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Task</small>
                                        <div class="fw-semibold">{{ $checklist->task->task_name }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="modern-card p-4 mb-4">
                        <h5 class="fw-bold text-dark mb-3">Task Notes</h5>
                        <textarea name="notes" class="form-control-modern" rows="4" placeholder="Add any notes or observations about this task...">{{ old('notes', $checklist->notes) }}</textarea>
                        <small class="text-muted">These notes will be saved automatically</small>
                    </div>

                    <!-- Photo Upload Section -->
                    <div class="modern-card p-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold text-dark mb-0">Photo Documentation</h5>
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                Minimum 8 photos required
                            </span>
                        </div>
                        
                        <!-- Upload Area -->
                        <div class="upload-area border-2 border-dashed border-primary border-opacity-25 rounded-3 p-4 text-center mb-4" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.05) 0%, rgba(99, 102, 241, 0.1) 100%);">
                            <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 48px; height: 48px;">
                                <i class="bi bi-camera text-white fs-4"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-2">Upload Photos</h6>
                            <p class="text-muted mb-3">Drag and drop images here or click to browse</p>
                            <input type="file" name="photos[]" multiple accept="image/*" class="form-control-modern" id="photo-upload">
                            <label for="photo-upload" class="btn btn-outline-modern mt-2">
                                <i class="bi bi-cloud-upload me-2"></i>
                                Choose Files
                            </label>
                        </div>

                        <!-- Photo Grid -->
                        @if(count($images) > 0)
                            <div class="row g-3">
                                @foreach($images as $index => $img)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="position-relative">
                                            <div class="ratio ratio-1x1 border rounded-3 overflow-hidden">
                                                <img src="{{ $img }}" alt="Task photo {{ $index + 1 }}" class="w-100 h-100 object-fit-cover">
                                            </div>
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <span class="badge bg-dark bg-opacity-75 text-white px-2 py-1 rounded-pill">
                                                    {{ $index + 1 }}
                                                </span>
			</div>
							</div>
						</div>
					@endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 48px; height: 48px;">
                                    <i class="bi bi-image text-white fs-4"></i>
                                </div>
                                <p class="text-muted mb-0">No photos uploaded yet</p>
                            </div>
                        @endif
				</div>
			</div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Status Card -->
                    <div class="modern-card p-4 mb-4">
                        <h5 class="fw-bold text-dark mb-3">Task Status</h5>
                        
			<div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="gps_confirmed" value="1" id="gps" checked style="transform: scale(1.2);">
                            <label class="form-check-label fw-semibold" for="gps">
                                <i class="bi bi-geo-alt me-2 text-success"></i>
                                GPS Location Confirmed
                            </label>
                            <small class="text-muted d-block">Location verified (simulated)</small>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="checked_off" value="1" id="done" style="transform: scale(1.2);">
                            <label class="form-check-label fw-semibold" for="done">
                                <i class="bi bi-check-circle me-2 text-primary"></i>
                                Mark as Completed
                            </label>
                            <small class="text-muted d-block">Check this when task is finished</small>
                        </div>

                        <button type="submit" class="btn-modern w-100">
                            <i class="bi bi-save me-2"></i>
                            Save Checklist
                        </button>
                    </div>

                    <!-- Progress Card -->
                    <div class="modern-card p-4">
                        <h5 class="fw-bold text-dark mb-3">Progress</h5>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Photos Uploaded</span>
                                <span class="fw-semibold">{{ count($images) }}/8</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ min((count($images) / 8) * 100, 100) }}%"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Task Completion</span>
                                <span class="fw-semibold">{{ $checklist->checked_off ? '100%' : '0%' }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $checklist->checked_off ? '100' : '0' }}%"></div>
                            </div>
                        </div>

                        @if($checklist->start_time)
                            <div class="d-flex align-items-center text-muted small">
                                <i class="bi bi-clock me-2"></i>
                                Started: {{ $checklist->start_time->format('M d, Y H:i') }}
                            </div>
                        @endif

                        @if($checklist->end_time)
                            <div class="d-flex align-items-center text-muted small">
                                <i class="bi bi-check-circle me-2"></i>
                                Completed: {{ $checklist->end_time->format('M d, Y H:i') }}
                            </div>
                        @endif
                    </div>
			</div>
			</div>
		</form>
	</div>

	<script>
        // Autosave functionality
		const form = document.getElementById('checklist-form');
		let autosaveTimer = setInterval(() => {
			const fd = new FormData(form);
			fd.delete('photos[]'); // skip files for autosave to reduce payload
            fetch(form.action, { 
                method: 'POST', 
                headers: { 
                    'X-HTTP-Method-Override': 'PUT',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }, 
                body: fd 
            }).then(response => {
                if (response.ok) {
                    // Show autosave indicator
                    const indicator = document.createElement('div');
                    indicator.className = 'position-fixed top-0 end-0 m-3 badge bg-success';
                    indicator.innerHTML = '<i class="bi bi-check me-1"></i>Autosaved';
                    indicator.style.zIndex = '9999';
                    document.body.appendChild(indicator);
                    setTimeout(() => indicator.remove(), 2000);
                }
            });
		}, 5000);

        // Clean up on page unload
        window.addEventListener('beforeunload', () => clearInterval(autosaveTimer));

        // Photo upload preview
        document.getElementById('photo-upload').addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            const preview = document.createElement('div');
            preview.className = 'row g-3 mt-3';
            
            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-lg-3';
                    col.innerHTML = `
                        <div class="ratio ratio-1x1 border rounded-3 overflow-hidden">
                            <img src="${e.target.result}" alt="Preview" class="w-100 h-100 object-fit-cover">
                        </div>
                    `;
                    preview.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
            
            // Add preview to upload area
            const uploadArea = document.querySelector('.upload-area');
            uploadArea.appendChild(preview);
        });
	</script>
</x-app-layout>
