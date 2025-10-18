<x-app-layout>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">Admin Dashboard</h1>
                        <p class="text-muted mb-0">System overview and management controls</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('properties.create') }}" class="btn-modern">
                            <i class="bi bi-plus-circle me-2"></i>
                            New Property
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
            $propertyCount = \App\Models\Property::count();
            $roomCount = \App\Models\Room::count();
            $taskCount = \App\Models\Task::count();
            $today = now()->toDateString();
            $assignmentsToday = \App\Models\Assignment::whereDate('date',$today)->count();
            $completedChecklists = \App\Models\Checklist::where('checked_off', true)->whereDate('created_at', $today)->count();
            $activeUsers = \App\Models\User::where('role', '!=', 'admin')->count();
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
                            <p class="text-muted mb-0">Total Properties</p>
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

        <!-- Additional Stats Row -->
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

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="bi bi-people text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $activeUsers }}</h3>
                            <p class="text-muted mb-0">Active Users</p>
                        </div>
                        <a href="#" class="btn btn-outline-modern btn-sm">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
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
                            <a href="{{ route('activity.index') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-activity me-2"></i>
                                <span>View Activity</span>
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

