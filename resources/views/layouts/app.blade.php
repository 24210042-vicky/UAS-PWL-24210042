<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Siakad - @yield('title', 'Sistem Informasi Akademik')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <!-- FontAwesome & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Inter', sans-serif;
            color: #333;
        }

        /* Navbar styling */
        .navbar-custom {
            background: linear-gradient(135deg, #0b497f 0%, #062a4d 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }
        .navbar-custom .navbar-brand {
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 24px;
        }
        .navbar-custom .nav-item {
            margin-right: 12px;
        }
        .navbar-custom .nav-item:last-child {
            margin-right: 0;
        }
        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            padding: 8px 16px;
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }
        .navbar-custom .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 10px;
        }
        .navbar-custom .dropdown-item {
            border-radius: 6px;
            padding: 8px 15px;
            font-weight: 500;
            color: #444;
            transition: all 0.2s;
        }
        .navbar-custom .dropdown-item:hover {
            background-color: #f0f4f8;
            color: #0b497f;
        }

        /* Main Container */
        .main-content {
            padding: 40px 0;
            min-height: calc(100vh - 160px);
        }

        /* Premium Card styling */
        .card-premium {
            background: #fff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .card-header-premium {
            background: #ffffff;
            border-bottom: 1px solid #edf2f7;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-title-premium {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #1a202c;
        }
        .card-body-premium {
            padding: 25px;
        }

        /* Table Styling */
        .table-premium {
            margin-bottom: 0;
        }
        .table-premium thead th {
            background-color: #f8fafc;
            color: #4a5568;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 20px;
            border-bottom: 2px solid #edf2f7;
        }
        .table-premium tbody td {
            padding: 15px 20px;
            vertical-align: middle;
            color: #2d3748;
            font-size: 14px;
            border-bottom: 1px solid #edf2f7;
        }
        .table-premium tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Buttons */
        .btn-custom {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 20px;
            transition: all 0.2s;
        }
        .btn-primary-custom {
            background: #0b497f;
            color: #fff;
            border: none;
        }
        .btn-primary-custom:hover {
            background: #08345c;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(11, 73, 127, 0.2);
        }
        
        .action-btns .btn {
            padding: 6px 12px;
            font-size: 13px;
            margin-right: 5px;
            border-radius: 6px;
        }

        /* Form styling */
        .form-label {
            font-weight: 500;
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .form-control-custom {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .form-control-custom:focus {
            border-color: #0b497f;
            box-shadow: 0 0 0 3px rgba(11, 73, 127, 0.1);
        }

        /* Footer */
        .footer {
            background: #fff;
            padding: 20px 0;
            text-align: center;
            color: #718096;
            font-size: 14px;
            border-top: 1px solid #edf2f7;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list text-white" style="font-size: 1.5rem;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door me-1"></i> Dashboard
                        </a>
                    </li>
                    @if (Auth::check() && strtolower(Auth::user()->role ?? '') === 'admin')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-database me-1"></i> Master Data
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ action([App\Http\Controllers\DosenController::class, 'index']) }}"><i class="bi bi-person-video3 me-2 text-muted"></i>Data Dosen</a></li>
                            <li><a class="dropdown-item" href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}"><i class="bi bi-people me-2 text-muted"></i>Data Mahasiswa</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ action([App\Http\Controllers\JurusanController::class, 'index']) }}"><i class="bi bi-building me-2 text-muted"></i>Data Jurusan</a></li>
                            <li><a class="dropdown-item" href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}"><i class="bi bi-book me-2 text-muted"></i>Mata Kuliah</a></li>
                            <li><a class="dropdown-item" href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}"><i class="bi bi-journal-bookmark-fill me-2 text-muted"></i>Kelas</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ action([App\Http\Controllers\UserController::class, 'index']) }}"><i class="bi bi-person-gear me-2 text-muted"></i>Data Pengguna</a></li>
                        </ul>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('krs*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}">
                            <i class="bi bi-file-earmark-text me-1"></i> KRS
                        </a>
                    </li>
                    @if (Auth::check() && in_array(strtolower(Auth::user()->role ?? ''), ['mahasiswa', 'dosen']))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}">
                            <i class="bi bi-calendar3 me-1"></i> Jadwal
                        </a>
                    </li>
                    @endif
                </ul>
                
                <ul class="navbar-nav ms-auto">
                    @if (Auth::check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-white text-dark rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 32px; height: 32px; font-weight: bold;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                {{ Auth::user()->name }}
                                <span class="badge bg-warning text-dark ms-2 text-uppercase" style="font-size: 10px;">{{ Auth::user()->role ?? 'guest' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-key me-2 text-primary"></i>Ubah Password
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content flex-grow-1">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto">
        <div class="container">
            &copy; {{ date('Y') }} Sistem Informasi Akademik. All rights reserved.
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
