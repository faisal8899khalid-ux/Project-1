@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Checklists</h1>
                    <p class="text-muted mb-0">
                        @isset($assignments)
                            Today's assignments and tasks
                        @else
                            Review and manage property checklists
                        @endisset
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('calendar') }}" class="btn btn-outline-modern">
                        <i class="bi bi-calendar3 me-2"></i>
                        View Calendar
                    </a>
                </div>
            </div>
        </div>
    </div>

    @isset($assignments)
        <!-- Housekeeper View - Today's Assignments -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="modern-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold text-dark mb-0">Today's Assignments</h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            {{ now()->format('M d, Y') }}
                        </span>
                    </div>
                    
                    @if($assignments->isEmpty())
                        <div class="text-center py-5">
                            <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-calendar-x text-white fs-2"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-2">No assignments for today</h6>
                            <p class="text-muted mb-0">You're all caught up! Check your schedule for upcoming assignments.</p>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($assignments as $assignment)
                                <div class="col-md-6 col-lg-4">
                                    <div class="modern-card p-4 border border-primary border-opacity-25">
                                        <div class="d-flex align-items-start justify-content-between mb-3">
                                            <div class="icon-wrapper icon-primary" style="width: 48px; height: 48px;">
                                                <i class="bi bi-building text-white fs-4"></i>
                                            </div>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                Active
                                            </span>
                                        </div>
                                        
                                        <h6 class="fw-bold text-dark mb-2">{{ $assignment->property->name }}</h6>
                                        <p class="text-muted small mb-3">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $assignment->property->beds }} beds, {{ $assignment->property->baths }} baths
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $assignment->date->format('M d, Y') }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="bi bi-list-check me-1"></i>
                                                {{ $assignment->property->tasks->count() }} tasks
                                            </small>
                                        </div>
                                        
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('checklists.create', ['property' => $assignment->property->id]) }}" class="btn-modern flex-grow-1 text-center">
                                                <i class="bi bi-clipboard-check me-2"></i>
                                                Start Checklist
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <!-- Admin/Owner View - Properties List -->
        <div class="row">
            <div class="col-12">
                <div class="modern-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold text-dark mb-0">Select Property</h5>
                        <small class="text-muted">Choose a property to review checklists</small>
                    </div>
                    
                    @if($properties->isEmpty())
                        <div class="text-center py-5">
                            <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-building text-white fs-2"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-2">No properties available</h6>
                            <p class="text-muted mb-0">No properties found to review checklists.</p>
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
                                            <a href="{{ route('checklists.index', ['property' => $property->id]) }}" class="btn btn-outline-modern btn-sm">
                                                <i class="bi bi-arrow-right me-1"></i>
                                                View Checklists
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endisset
</div>
@endsection
