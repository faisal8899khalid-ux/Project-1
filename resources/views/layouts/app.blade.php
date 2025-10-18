<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { font-size: 85%; }
        :root {
            --primary: #3b82f6; /* darker blue */
            --primary-dark: #3b82f6; /* same to keep solid */
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --light: #f8fafc;
            --dark: #1e293b;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #dbeafe; /* slightly darker light blue */
            min-height: 100vh;
            margin: 0;
            color: var(--gray-800);
            font-size: 0.95rem; /* slightly smaller default */
        }

        .app-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
            background: var(--gray-50);
            border-radius: 24px 24px 24px 24px;
            margin-top: 2rem;
            margin-left:50px;
            margin-right:50px;
            margin-bottom:10px;
            box-shadow: var(--shadow-xl);
            position: relative;
            z-index: 10;
        }

        /* Constrain inner width so cards don't stretch to the edges */
        .content-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-lg);
        }

        .modern-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .modern-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .btn-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 500;
            color: white;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-modern:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid var(--primary);
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 500;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .btn-outline-modern:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        .status-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-sm);
        }

        .status-error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-sm);
        }

        .navbar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-sm);
        }

        .sidebar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-sm);
        }

        .nav-link-modern {
            color: var(--gray-600);
            padding: 12px 14px;
            border-radius: 12px;
            margin: 8px 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link-modern:hover {
            background: var(--gray-100);
            color: var(--primary);
        }

        .nav-link-modern.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-4px);
        }

        .icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .icon-primary { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); }
        .icon-success { background: linear-gradient(135deg, var(--success) 0%, #059669 100%); }
        .icon-warning { background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%); }
        .icon-info { background: linear-gradient(135deg, var(--info) 0%, #0891b2 100%); }

        .form-control-modern {
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            width: 100%;
            display: block;
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .table-modern {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
        }

        .table-modern th {
            background: var(--gray-50);
            border: none;
            padding: 16px;
            font-weight: 600;
            color: var(--gray-700);
        }

        .table-modern td {
            border: none;
            padding: 16px;
            border-bottom: 1px solid var(--gray-100);
        }

        .table-modern tbody tr:hover {
            background: var(--gray-50);
        }

        .sidebar-modern .nav .nav-item { margin-bottom: 8px; }

        @media (max-width: 768px) {
            .main-content {
                margin-top: 1rem;
                border-radius: 16px 16px 0 0;
            }
            .content-container { max-width: 100%; padding: 0 0.5rem; }
            
            .stats-card {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        @include('layouts.partials.navbar')
        
        @php
            $isAuthPage = request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('password.*') || request()->routeIs('verification.*');
        @endphp

        <div class="container-fluid px-0">
            <div class="row g-0">
                @auth
                    @include('layouts.partials.sidebar')
                    <main class="col-12 col-lg-10">
                        <div class="main-content p-4">
                            <div class="content-container">
                @else
                    @if($isAuthPage)
                        <main class="col-12">
                            <div class="py-5">
                                <div class="content-container">
                    @else
                        <main class="col-12">
                            <div class="main-content p-4">
                                <div class="content-container">
                    @endif
                @endauth
                    @if(session('status'))
                        <div class="status-success d-flex align-items-center mb-4">
                            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="status-error mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Please correct the following errors:</strong>
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    {{ $slot ?? '' }}
                    @yield('content')
                            </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
