<aside class="col-12 col-lg-2 sidebar-modern min-vh-100 d-flex flex-column p-0">
    @auth
        <div class="p-4 border-bottom">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-person-fill text-white fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                    <div class="text-muted small text-capitalize">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex-grow-1 p-3">
            <div class="fw-bold mb-3 text-uppercase small text-muted px-2">Navigation</div>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link-modern {{ request()->routeIs('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-3"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                @if(auth()->user()->isAdmin())
                    <li class="nav-item mb-2">
                        <a class="nav-link-modern {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="bi bi-people me-3"></i>
                            <span>Users</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('activity.*') ? 'active' : '' }}" href="{{ route('activity.index') }}">
                            <i class="bi bi-activity me-3"></i>
                            <span>Activity Logs</span>
                        </a>
                    </li>
                @endif
                
                @if(auth()->user()->isAdmin() || auth()->user()->isOwner())
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('properties.*') ? 'active' : '' }}" href="{{ route('properties.index') }}">
                            <i class="bi bi-building me-3"></i>
                            <span>Properties</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">
                            <i class="bi bi-door-closed me-3"></i>
                            <span>Rooms</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
                            <i class="bi bi-list-check me-3"></i>
                            <span>Tasks</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('assignments.*') ? 'active' : '' }}" href="{{ route('assignments.index') }}">
                            <i class="bi bi-person-bounding-box me-3"></i>
                            <span>Assignments</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('calendar') ? 'active' : '' }}" href="{{ route('calendar') }}">
                            <i class="bi bi-calendar3 me-3"></i>
                            <span>Calendar</span>
                        </a>
                    </li>
                @endif
                
                @if(auth()->user()->isHousekeeper())
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('checklists.*') ? 'active' : '' }}" href="{{ route('checklists.index') }}">
                            <i class="bi bi-clipboard-check me-3"></i>
                            <span>My Checklists</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('calendar') ? 'active' : '' }}" href="{{ route('calendar') }}">
                            <i class="bi bi-calendar3 me-3"></i>
                            <span>My Schedule</span>
                        </a>
                    </li>
                @else
                    <li class="nav-item mb-1">
                        <a class="nav-link-modern {{ request()->routeIs('checklists.*') ? 'active' : '' }}" href="{{ route('checklists.index') }}">
                            <i class="bi bi-clipboard-check me-3"></i>
                            <span>Checklists</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="p-3 border-top">
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button class="btn btn-outline-modern w-100 d-flex align-items-center justify-content-center">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    @endauth
</aside>


