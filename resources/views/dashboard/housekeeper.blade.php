<x-app-layout>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">My Dashboard</h1>
                        <p class="text-muted mb-0">Today's schedule and task management</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('checklists.index') }}" class="btn-modern">
                            <i class="bi bi-clipboard-check me-2"></i>
                            My Checklists
                        </a>
                        <a href="{{ route('calendar') }}" class="btn btn-outline-modern">
                            <i class="bi bi-calendar3 me-2"></i>
                            My Schedule
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $today = now()->toDateString();
            $assignments = \App\Models\Assignment::with('property')->where('housekeeper_id',auth()->id())->whereDate('date',$today)->get();
            $completedToday = \App\Models\Checklist::where('user_id', auth()->id())->where('checked_off', true)->whereDate('created_at', $today)->count();
            $pendingTasks = \App\Models\Checklist::where('user_id', auth()->id())->where('checked_off', false)->whereDate('created_at', $today)->count();
        @endphp

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-primary">
                        <i class="bi bi-calendar-check text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $assignments->count() }}</h3>
                            <p class="text-muted mb-0">Today's Assignments</p>
                        </div>
                        <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-success">
                        <i class="bi bi-check-circle text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $completedToday }}</h3>
                            <p class="text-muted mb-0">Completed Tasks</p>
                        </div>
                        <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-warning">
                        <i class="bi bi-clock text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">{{ $pendingTasks }}</h3>
                            <p class="text-muted mb-0">Pending Tasks</p>
                        </div>
                        <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="stats-card">
                    <div class="icon-wrapper icon-info">
                        <i class="bi bi-graph-up text-white fs-4"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            @php $totalToday = $completedToday + $pendingTasks; @endphp
                            <h3 class="fw-bold text-dark mb-1">{{ $totalToday > 0 ? round(($completedToday / $totalToday) * 100) : 0 }}%</h3>
                            <p class="text-muted mb-0">Completion Rate</p>
                        </div>
                        <i class="bi bi-arrow-right text-muted"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Assignments -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="modern-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold text-dark mb-0">Today's Assignments</h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            {{ $today }}
                        </span>
                    </div>
                    
                    @if($assignments->isEmpty())
                        <div class="text-center py-5">
                            <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-calendar-x text-white fs-2"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-2">No assignments for today</h6>
                            <p class="text-muted mb-0">You're all caught up! Check your schedule for upcoming assignments.</p>
                            <a href="{{ route('calendar') }}" class="btn btn-outline-modern mt-3">
                                <i class="bi bi-calendar3 me-2"></i>
                                View Schedule
                            </a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($assignments as $assignment)
                                <div class="col-md-6 col-lg-4">
                                    <div class="modern-card p-3 border border-primary border-opacity-25">
                                        <div class="d-flex align-items-start justify-content-between mb-3">
                                            <div class="icon-wrapper icon-primary" style="width: 40px; height: 40px;">
                                                <i class="bi bi-building text-white"></i>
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
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('checklists.index') }}" class="btn-modern flex-grow-1 text-center">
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

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="modern-card p-4">
                    <h5 class="fw-bold text-dark mb-3">Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('checklists.index') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-clipboard-check me-2"></i>
                                <span>View All Checklists</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('calendar') }}" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar3 me-2"></i>
                                <span>My Schedule</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#" class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-person-gear me-2"></i>
                                <span>My Profile</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

