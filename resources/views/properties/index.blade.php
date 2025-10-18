@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Properties</h1>
                    <p class="text-muted mb-0">Manage your property portfolio</p>
                </div>
                <a href="{{ route('properties.create') }}" class="btn-modern">
                    <i class="bi bi-plus-circle me-2"></i>
                    Add Property
                </a>
            </div>
        </div>
    </div>

    @if($properties->count() > 0)
        <!-- Properties Grid -->
        <div class="row g-4 mb-4">
            @foreach($properties as $property)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="modern-card p-4 h-100">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="icon-wrapper icon-primary" style="width: 48px; height: 48px;">
                                <i class="bi bi-building text-white fs-4"></i>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 12px;">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('properties.show', $property) }}">
                                            <i class="bi bi-eye me-3"></i>
                                            <span>View Details</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('properties.edit', $property) }}">
                                            <i class="bi bi-pencil me-3"></i>
                                            <span>Edit Property</span>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-2"></li>
                                    <li>
                                        <form action="{{ route('properties.destroy', $property) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this property?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item d-flex align-items-center py-2 text-danger" type="submit">
                                                <i class="bi bi-trash me-3"></i>
                                                <span>Delete Property</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold text-dark mb-2">{{ $property->name }}</h5>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="bi bi-bed me-1"></i>
                                    <span>{{ $property->beds }} beds</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="bi bi-droplet me-1"></i>
                                    <span>{{ $property->baths }} baths</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">
                                <i class="bi bi-door-closed me-1"></i>
                                {{ $property->rooms->count() }} rooms
                            </small>
                            <small class="text-muted">
                                <i class="bi bi-list-check me-1"></i>
                                {{ $property->tasks->count() }} tasks
                            </small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-modern flex-grow-1">
                                <i class="bi bi-eye me-1"></i>
                                View
                            </a>
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-modern">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($properties->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $properties->links() }}
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="row">
            <div class="col-12">
                <div class="modern-card p-5 text-center">
                    <div class="icon-wrapper icon-primary mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-building text-white fs-1"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-3">No properties yet</h4>
                    <p class="text-muted mb-4">Start building your property portfolio by adding your first property.</p>
                    <a href="{{ route('properties.create') }}" class="btn-modern">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add Your First Property
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
