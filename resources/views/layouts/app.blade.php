<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Nilai Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f5f5f5;
        }

        .wrapper {
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--primary-color);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            padding-top: 20px;
            z-index: 1000;
        }

        .sidebar .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar .logo h4 {
            margin: 0;
            font-size: 18px;
        }

        .sidebar .logo p {
            font-size: 12px;
            margin: 5px 0 0 0;
            opacity: 0.7;
        }

        .sidebar .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar .nav-menu li {
            padding: 0;
            margin: 0;
        }

        .sidebar .nav-menu a {
            display: block;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: #3498db;
            color: white;
        }

        .sidebar .nav-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: #3498db;
            color: white;
        }

        .sidebar .nav-menu i {
            margin-right: 10px;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Navbar */
        .navbar-custom {
            background-color: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .navbar-brand {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Content Area */
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .page-header .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin: 0;
        }

        /* Cards */
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
            border-radius: 8px 8px 0 0;
        }

        /* Buttons */
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }

        .btn-warning {
            color: white;
        }

        /* Tables */
        .table {
            background-color: white;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #e0e0e0;
            color: var(--primary-color);
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Alert */
        .alert {
            border-radius: 8px;
            border: none;
        }

        /* Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .content::-webkit-scrollbar {
            width: 8px;
        }

        .content::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .content::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Responsive */
        @media (max-width: 768px) {
            :root {
                --sidebar-width: 0;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                width: 260px;
                z-index: 2000;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="logo">
                <h4>Sistem Nilai</h4>
                <p>SMAS PGRI CIBINONG</p>
            </div>

            <ul class="nav-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="@if (request()->routeIs('dashboard')) active @endif">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('grades.index') }}" class="@if (request()->routeIs('grades.*')) active @endif">
                        <i class="bi bi-building"></i>
                        <span>Kelas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('students.index') }}" class="@if (request()->routeIs('students.*')) active @endif">
                        <i class="bi bi-people"></i>
                        <span>Siswa</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('teachers.index') }}" class="@if (request()->routeIs('teachers.*')) active @endif">
                        <i class="bi bi-person-badge"></i>
                        <span>Guru</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('subjects.index') }}" class="@if (request()->routeIs('subjects.*')) active @endif">
                        <i class="bi bi-book"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('teacher-grades.index') }}" class="@if (request()->routeIs('teacher-grades.*')) active @endif">
                        <i class="bi bi-diagram-3"></i>
                        <span>Guru Kelas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('teacher-subjects.index') }}" class="@if (request()->routeIs('teacher-subjects.*')) active @endif">
                        <i class="bi bi-diagram-2"></i>
                        <span>Guru Mapel</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('scores.index') }}" class="@if (request()->routeIs('scores.*')) active @endif">
                        <i class="bi bi-pencil-square"></i>
                        <span>Nilai</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <nav class="navbar-custom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-secondary me-3 d-md-none" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <h5 class="mb-0">@yield('subtitle', 'Sistem Nilai Sekolah')</h5>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="me-2">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" title="Logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>

            <!-- Content -->
            <div class="content">
                <!-- Alert Messages -->
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @yield('scripts')
</body>
</html>
