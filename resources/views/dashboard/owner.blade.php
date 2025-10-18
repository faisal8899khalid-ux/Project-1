<x-app-layout>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">Property Portfolio</h1>
                        <p class="text-muted mb-0">Manage your properties and track performance</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('properties.create') }}" class="btn-modern">
                            <i class="bi bi-plus-circle me-2"></i>
                            Add Property
                        </a>
                        <a href="{{ route('calendar') }}" class="btn btn-outline-modern">
                            <i class="bi bi-calendar3 me-2"></i>
                            View Calendar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $ownerId = auth()->id();
            $propertyCount = \App\Models\Property::where('user_id',$ownerId)->count();
            $roomCount = \App\Models\Room::whereHas('property', fn($q)=>$q->where('user_id',$ownerId))->count();
            $taskCount = \App\Models\Task::where('property_id', '>', 0)->whereHas('property', fn($q)=>$q->where('user_id',$ownerId))->count();
            $today = now()->toDateString();
            $assignmentsToday = \App\Models\Assignment::whereHas('property', fn($q)=>$q->where('user_id',$ownerId))->whereDate('date',$today)->count();
            $completedChecklists = \App\Models\Checklist::whereHas('property', fn($q)=>$q->where('user_id',$ownerId))->where('checked_off', true)->whereDate('created_at', $today)->count();
            $properties = \App\Models\Property::where('user_id', $ownerId)->with(['rooms', 'assignments' => function($q) use ($today) { $q->whereDate('date', $today); }])->get();
        @endphp

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-primary">
                        <i class="bi bi-building text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $propertyCount }}</h3>
                            <p class="text-muted mb-0">Your Properties</p>
                        </div>
                        <a href="{{ route('properties.index') }}" class="btn btn-outline-modern btn-sm">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-success">
                        <i class="bi bi-door-closed text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $roomCount }}</h3>
                            <p class="text-muted mb-0">Total Rooms</p>
                        </div>
                        <a href="{{ route('rooms.index') }}" class="btn btn-outline-modern btn-sm">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-warning">
                        <i class="bi bi-list-check text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $taskCount }}</h3>
                            <p class="text-muted mb-0">Total Tasks</p>
                        </div>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-modern btn-sm">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-info">
                        <i class="bi bi-calendar-check text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $assignmentsToday }}</h3>
                            <p class="text-muted mb-0">Today's Assignments</p>
                        </div>
                        <a href="{{ route('calendar') }}" class="btn btn-outline-modern btn-sm">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                        <i class="bi bi-clipboard-check text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $completedChecklists }}</h3>
                            <p class="text-muted mb-0">Completed Today</p>
                        </div>
                        <a href="{{ route('checklists.index') }}" class="btn btn-outline-modern btn-sm">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Properties Overview -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="modern-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold text-dark mb-0">Your Properties</h5>
                        <a href="{{ route('properties.create') }}" class="btn-modern">
                            <i class="bi bi-plus-circle me-2"></i>
                            Add Property
                        </a>
                    </div>
                    
                    @if($properties->isEmpty())
                        <div class="text-center py-5">
                            <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-building text-white fs-2"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-2">No properties yet</h6>
                            <p class="text-muted mb-0">Start by adding your first property to begin managing housekeeping tasks.</p>
                            <a href="{{ route('properties.create') }}" class="btn-modern mt-3">
                                <i class="bi bi-plus-circle me-2"></i>
                                Add Your First Property
                            </a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($properties as $property)
                                <div class="col-md-6 col-lg-4">
                                    <div class="modern-card p-3">
                                        <div class="d-flex align-items-start justify-content-between mb-3">
                                            <div class="icon-wrapper icon-primary" style="width: 40px; height: 40px;">
                                                <i class="bi bi-building text-white"></i>
                                            </div>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill">
                                                {{ $property->rooms->count() }} rooms
                                            </span>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-2">{{ $property->name }}</h6>
                                        <p class="text-muted small mb-3">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $property->beds }} beds, {{ $property->baths }} baths
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="bi bi-list-check me-1"></i>
                                                {{ $property->tasks->count() }} tasks
                                            </small>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-modern btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-modern btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="modern-card p-4">
                    <h5 class="fw-bold text-dark mb-3">Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('properties.create') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-building me-2"></i>
                                <span>Add Property</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('assignments.create') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-person-plus me-2"></i>
                                <span>Assign Housekeeper</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('checklists.index') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-clipboard-check me-2"></i>
                                <span>View Checklists</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('calendar') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar3 me-2"></i>
                                <span>View Calendar</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

