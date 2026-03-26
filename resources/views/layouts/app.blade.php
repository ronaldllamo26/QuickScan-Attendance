<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickScan Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
            color: #1a1a2e;
        }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            width: 240px;
            background-color: #1a1a2e;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            z-index: 100;
        }

        .sidebar-brand {
            color: #ffffff;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand span {
            color: #4f8ef7;
        }

        .nav-link {
            color: rgba(255,255,255,0.6) !important;
            padding: 0.65rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(79, 142, 247, 0.15);
            color: #4f8ef7 !important;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            opacity: 0.7;
        }

        .main-content {
            margin-left: 240px;
            padding: 2rem 2.5rem;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .page-header h4 {
            font-weight: 700;
            color: #1a1a2e;
            margin: 0;
        }

        .page-header p {
            color: #6c757d;
            font-size: 0.875rem;
            margin: 0.25rem 0 0;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
            border-radius: 12px 12px 0 0 !important;
            padding: 1rem 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .table th {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            border-bottom: 2px solid #f0f0f0;
            padding: 0.85rem 1rem;
        }

        .table td {
            font-size: 0.9rem;
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-color: #f5f5f5;
        }

        .table tbody tr:hover {
            background-color: #f8f9ff;
        }

        .btn-primary {
            background-color: #4f8ef7;
            border-color: #4f8ef7;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1.1rem;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #3a7ae8;
            border-color: #3a7ae8;
        }

        .btn-secondary {
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1.1rem;
            border-radius: 8px;
        }

        .btn-danger {
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1.1rem;
            border-radius: 8px;
        }

        .btn-success {
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1.1rem;
            border-radius: 8px;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.4em 0.75em;
            border-radius: 6px;
        }

        .alert {
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #444;
        }

        .form-control {
            border-radius: 8px;
            border-color: #e0e0e0;
            font-size: 0.9rem;
            padding: 0.55rem 0.85rem;
        }

        .form-control:focus {
            border-color: #4f8ef7;
            box-shadow: 0 0 0 3px rgba(79,142,247,0.15);
        }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a2e;
            line-height: 1.2;
        }

        .stat-card .stat-sub {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.2rem;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">Quick<span>Scan</span></div>

    <a href="{{ route('students.index') }}"
       class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
        </svg>
        Students
    </a>

    <a href="{{ route('attendance.scan') }}"
       class="nav-link {{ request()->routeIs('attendance.scan') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
        </svg>
        Scan Attendance
    </a>

    <a href="{{ route('attendance.index') }}"
       class="nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        Attendance Records
    </a>
</div>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>