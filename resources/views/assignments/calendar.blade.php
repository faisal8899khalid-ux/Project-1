<x-app-layout>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">Cleaning Calendar</h1>
                        <p class="text-muted mb-0">View and manage cleaning assignments</p>
                    </div>
                    <div class="d-flex gap-2">
                        @if(auth()->user()->isAdmin() || auth()->user()->isOwner())
                        <a href="{{ route('assignments.create') }}" class="btn-modern">
                            <i class="bi bi-plus-circle me-2"></i>
                            New Assignment
                        </a>
                        <a href="{{ route('assignments.index') }}" class="btn btn-outline-modern">
                            <i class="bi bi-list me-2"></i>
                            List View
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Controls -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="modern-card p-4">
                    <form method="get" class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <label class="text-muted small fw-semibold">Month</label>
                            <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" class="form-control-modern" style="max-width: 200px;">
                        </div>
                        <button class="btn-modern">
                            <i class="bi bi-search me-2"></i>
                            Go
                        </button>
                        <div class="ms-auto d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="icon-wrapper icon-primary" style="width: 16px; height: 16px;"></div>
                                <small class="text-muted">Assignment</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="icon-wrapper icon-success" style="width: 16px; height: 16px;"></div>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @php
            $start = \Carbon\Carbon::parse(request('month', now()->format('Y-m')).'-01')->startOfMonth();
            $end = (clone $start)->endOfMonth();
            $cursor = $start->copy()->startOfWeek();
            $today = now()->toDateString();
        @endphp

        <!-- Modern Calendar -->
        <div class="row">
            <div class="col-12">
                <div class="modern-card p-0 overflow-hidden">
                    <!-- Calendar Header -->
                    <div class="bg-primary text-white p-3">
                        <div class="row g-0">
                            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
                                <div class="col text-center">
                                    <div class="fw-bold">{{ $day }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Calendar Body -->
                    <div class="calendar-body">
                        @while($cursor <= $end || $cursor->isSunday())
                            <div class="row g-0 border-bottom">
                                @for($i=0; $i<7; $i++)
                                    <div class="col calendar-day {{ $cursor->month !== $start->month ? 'calendar-day-other-month' : '' }} {{ $cursor->toDateString() === $today ? 'calendar-day-today' : '' }}" style="min-height: 120px;">
                                        <div class="p-3 h-100">
                                            <!-- Date Header -->
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="fw-bold {{ $cursor->month !== $start->month ? 'text-muted' : '' }} {{ $cursor->toDateString() === $today ? 'text-primary' : '' }}">
                                                    {{ $cursor->format('j') }}
                                                </div>
                                                @if($cursor->toDateString() === $today)
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill small">Today</span>
                                                @endif
                                            </div>

                                            <!-- Events -->
                                            <div class="calendar-events">
                                                @foreach(($events[$cursor->toDateString()] ?? []) as $event)
                                                    <div class="calendar-event mb-2">
                                                        <div class="d-flex align-items-center p-2 rounded-3" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white;">
                                                            <div class="icon-wrapper me-2" style="width: 24px; height: 24px; background: rgba(255,255,255,0.2);">
                                                                <i class="bi bi-building text-white" style="font-size: 12px;"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <div class="fw-semibold small">{{ $event['property'] }}</div>
                                                                <div class="small opacity-75">{{ $event['housekeeper'] }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <!-- Add Assignment Button for Future Dates -->
                                            @if((auth()->user()->isAdmin() || auth()->user()->isOwner()) && $cursor->toDateString() >= $today && $cursor->month === $start->month)
                                                <div class="mt-2">
                                                    <a href="{{ route('assignments.create', ['date' => $cursor->toDateString()]) }}" class="btn btn-outline-modern btn-sm w-100">
                                                        <i class="bi bi-plus me-1"></i>
                                                        Add
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @php $cursor->addDay(); @endphp
                                @endfor
                            </div>
                        @endwhile
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Stats -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="modern-card p-4">
                    <h5 class="fw-bold text-dark mb-3">Monthly Overview</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper icon-primary me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-calendar-check text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ collect($events)->flatten(1)->count() }}</div>
                                    <small class="text-muted">Total Assignments</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper icon-success me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-check-circle text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ count(array_filter($events, fn($day) => count($day) > 0)) }}</div>
                                    <small class="text-muted">Days with Assignments</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper icon-warning me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-people text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ collect($events)->flatten(1)->pluck('housekeeper')->unique()->count() }}</div>
                                    <small class="text-muted">Active Housekeepers</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="icon-wrapper icon-info me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-building text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ collect($events)->flatten(1)->pluck('property')->unique()->count() }}</div>
                                    <small class="text-muted">Properties Scheduled</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .calendar-day {
            border-right: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .calendar-day:hover {
            background: var(--gray-50);
        }

        .calendar-day-other-month {
            background: var(--gray-50);
            opacity: 0.6;
        }

        .calendar-day-today {
            background: rgba(59, 130, 246, 0.12);
            border-left: 4px solid var(--primary);
        }

        .calendar-event {
            font-size: 0.8rem;
        }

        .calendar-events {
            max-height: 80px;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .calendar-day {
                min-height: 100px;
            }
            
            .calendar-events {
                max-height: 60px;
            }
        }
    </style>
</x-app-layout>
