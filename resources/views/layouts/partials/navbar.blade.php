<nav class="navbar navbar-expand-lg navbar-modern sticky-top" style="z-index: 1030;">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold d-flex align-items-center text-decoration-none" href="/">
            <div class="icon-wrapper icon-primary me-3">
                <i class="bi bi-house-heart text-white fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-dark fs-5">Housekeeper Pro</div>
                <small class="text-muted">Property Management</small>
            </div>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#topnav" aria-controls="topnav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list fs-4"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="topnav">
            <ul class="navbar-nav ms-auto align-items-center gap-3">
                @auth
                    <li class="nav-item">
                        <a class="nav-link-modern d-flex align-items-center" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link-modern dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                <i class="bi bi-person-fill text-white"></i>
                            </div>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold">{{ auth()->user()->name }}</span>
                                <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 16px; min-width: 200px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person-fill text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                        <small class="text-muted">{{ auth()->user()->email }}</small>
                                    </div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-3"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="#">
                                    <i class="bi bi-gear me-3"></i>
                                    <span>Settings</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-3"></i>
                                    <span>Logout</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="post" class="d-none">@csrf</form>
                @endauth
                
                @guest
                    <li class="nav-item">
                        <a class="btn-modern text-decoration-none" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login
                        </a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>


