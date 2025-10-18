@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">{{ $property->name }}</h1>
                <p class="text-muted mb-0">{{ $property->beds }} beds • {{ $property->baths }} baths</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-modern">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <a href="{{ route('properties.index') }}" class="btn btn-outline-modern">Back</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="modern-card p-4">
                <h6 class="fw-bold text-dark mb-3">Summary</h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stats-card">
                            <div class="icon-wrapper icon-primary"><i class="bi bi-door-closed text-white"></i></div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <h3 class="fw-bold text-dark mb-1">{{ $property->rooms()->count() }}</h3>
                                    <p class="text-muted mb-0">Rooms</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stats-card">
                            <div class="icon-wrapper icon-warning"><i class="bi bi-list-check text-white"></i></div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <h3 class="fw-bold text-dark mb-1">{{ $property->tasks()->count() }}</h3>
                                    <p class="text-muted mb-0">Tasks</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="modern-card p-4">
                <h6 class="fw-bold text-dark mb-3">Details</h6>
                <div class="table-modern">
                    <table class="table mb-0">
                        <tbody>
                            <tr>
                                <th class="w-25">Name</th>
                                <td>{{ $property->name }}</td>
                            </tr>
                            <tr>
                                <th>Beds</th>
                                <td>{{ $property->beds }}</td>
                            </tr>
                            <tr>
                                <th>Baths</th>
                                <td>{{ $property->baths }}</td>
                            </tr>
                            <tr>
                                <th>Owner</th>
                                <td>{{ optional($property->user)->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Created</th>
                                <td>{{ $property->created_at?->format('Y-m-d') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
