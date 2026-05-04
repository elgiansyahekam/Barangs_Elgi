<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Inventaris</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }

        body { font-family: 'Source Sans Pro', sans-serif; background-color: #f4f6f9; }
        .main-header { background: white; border-bottom: 2px solid #e0e0e0; }
        .navbar-text { font-size: 18px; font-weight: 700; color: #333; }
        .main-sidebar { background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%); }
        .brand-link { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-bottom: 1px solid rgba(255,255,255,0.1); height: 65px; display: flex; align-items: center; padding: 0 15px; font-weight: 700; font-size: 20px; }
        .brand-link i { margin-right: 10px; font-size: 24px; }
        .user-panel { background: rgba(255,255,255,0.05); border-radius: 8px; margin: 15px 10px; padding: 15px; }
        .user-panel img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.3); }
        .nav-sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; border-radius: 6px;  margin: 5px 10px; border-left: 3px solid transparent; transition: all 0.3s; }
        .nav-sidebar .nav-link:hover { background: rgba(255,255,255,0.1); color: white; border-left-color: #667eea; padding-left: 18px; }
        .nav-sidebar .nav-link.active { background: rgba(102, 126, 234, 0.2); color: white; border-left-color: #667eea; padding-left: 18px; font-weight: 600; }
        .nav-treeview .nav-link { padding-left: 45px; font-size: 14px; margin: 3px 10px; }
        .content-header { padding: 20px; background: white; border-bottom: 1px solid #e0e0e0; margin-bottom: 20px; }
        .content-header h1 { font-size: 28px; font-weight: 700; color: #333; margin: 0; }
        .breadcrumb { background: transparent; padding: 10px 0; }
        .breadcrumb-item.active { color: #667eea; font-weight: 600; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border-radius: 8px; }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 15px 20px; font-weight: 600; border-radius: 8px 8px 0 0; }
        .small-box { border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border: none; transition: all 0.3s; }
        .small-box:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .small-box h3 { font-size: 32px; font-weight: 700; margin: 0; }
        .small-box-footer { padding: 12px 15px; background: rgba(0,0,0,0.05); text-decoration: none; display: block; font-size: 13px; font-weight: 600; transition: all 0.3s; }
        .small-box-footer:hover { background: rgba(0,0,0,0.1);  }
        .main-footer { background: white; border-top: 1px solid #e0e0e0; padding: 15px 20px; color: #666; font-size: 13px; }

        /* Logout button styling */
        .nav-item form button[type="submit"] { font-family: inherit; }
        .nav-item form button[type="submit"]:hover { background: rgba(255,255,255,0.1) !important; color: white !important; border-radius: 6px; margin: 5px 10px; }
    </style>

    @yield('extra-css')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <span class="navbar-text mx-3">Sistem Inventaris</span>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" data-widget="navbar-search" href="#"><i class="fas fa-search"></i></a>
                <div class="navbar-search-block">
                    <form class="form-inline">
                        <div class="input-group input-group-sm">
                            <input class="form-control form-control-navbar" type="search" placeholder="Cari..." aria-label="Search">
                            <div class="input-group-append">
                                <button class="btn btn-navbar" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-user-circle fa-lg"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right" style="min-width: 250px;">
                    <span class="dropdown-header">{{ Auth::user()->name }}</span>
                    <span class="dropdown-header text-muted" style="font-size: 11px; font-weight: normal;">{{ Auth::user()->email }}</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item"><i class="fas fa-user mr-2"></i> Profil</a>
                    <a href="#" class="dropdown-item"><i class="fas fa-cog mr-2"></i> Pengaturan</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; border: none; background: none; padding: 10px 20px; cursor: pointer; color: #333;">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <i class="fas fa-warehouse"></i>
            <span>Inventaris</span>
        </a>
        <div class="sidebar">
            <div class="user-panel d-flex">
                <div class="image mr-3">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=667eea&color=fff&bold=true" alt="User">
                </div>
                <div class="info">
                    <a href="#" class="d-block text-white">{{ Auth::user()->name }}</a>
                    <small>@if(Auth::user()->isAdmin()) Admin @else Teknisi @endif</small>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link @if(Route::currentRouteName() == 'dashboard') active @endif">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    @if(Auth::user()->isAdmin())
                        <li class="nav-item @if(in_array(Route::currentRouteName(), ['barangs.index', 'barangs.create', 'barangs.edit'])) menu-open @endif">
                            <a href="#" class="nav-link @if(in_array(Route::currentRouteName(), ['barangs.index', 'barangs.create', 'barangs.edit'])) active @endif">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Barang <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('barangs.index') }}" class="nav-link @if(Route::currentRouteName() == 'barangs.index') active @endif"><i class="far fa-circle nav-icon"></i><p>Daftar Barang</p></a></li>
                                <li class="nav-item"><a href="{{ route('barangs.create') }}" class="nav-link @if(Route::currentRouteName() == 'barangs.create') active @endif"><i class="far fa-circle nav-icon"></i><p>Tambah Barang</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(in_array(Route::currentRouteName(), ['barang-masuks.index', 'barang-masuks.create'])) menu-open @endif">
                            <a href="#" class="nav-link @if(in_array(Route::currentRouteName(), ['barang-masuks.index', 'barang-masuks.create'])) active @endif">
                                <i class="nav-icon fas fa-arrow-circle-down"></i>
                                <p>Barang Masuk <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('barang-masuks.index') }}" class="nav-link @if(Route::currentRouteName() == 'barang-masuks.index') active @endif"><i class="far fa-circle nav-icon"></i><p>Daftar</p></a></li>
                                <li class="nav-item"><a href="{{ route('barang-masuks.create') }}" class="nav-link @if(Route::currentRouteName() == 'barang-masuks.create') active @endif"><i class="far fa-circle nav-icon"></i><p>Input Baru</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(in_array(Route::currentRouteName(), ['barang-keluars.index', 'barang-keluars.create'])) menu-open @endif">
                            <a href="#" class="nav-link @if(in_array(Route::currentRouteName(), ['barang-keluars.index', 'barang-keluars.create'])) active @endif">
                                <i class="nav-icon fas fa-arrow-circle-up"></i>
                                <p>Barang Keluar <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('barang-keluars.index') }}" class="nav-link @if(Route::currentRouteName() == 'barang-keluars.index') active @endif"><i class="far fa-circle nav-icon"></i><p>Daftar</p></a></li>
                                <li class="nav-item"><a href="{{ route('barang-keluars.create') }}" class="nav-link @if(Route::currentRouteName() == 'barang-keluars.create') active @endif"><i class="far fa-circle nav-icon"></i><p>Input Baru</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reports.summary') }}" class="nav-link @if(Route::currentRouteName() == 'reports.summary') active @endif">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>Laporan Admin</p>
                            </a>
                        </li>
                        <li class="nav-item @if(Route::currentRouteName() == 'pengambilans.index') menu-open @endif">
                            <a href="{{ route('pengambilans.index') }}" class="nav-link @if(Route::currentRouteName() == 'pengambilans.index') active @endif">
                                <i class="nav-icon fas fa-hands-helping"></i>
                                <p>Pengambilan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link @if(Route::currentRouteName() == 'users.index') active @endif">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Kelola User</p>
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('barangs.index') }}" class="nav-link @if(Route::currentRouteName() == 'barangs.index') active @endif">
                                <i class="nav-icon fas fa-search"></i>
                                <p>Cek Stok</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pengambilans.history') }}" class="nav-link @if(Route::currentRouteName() == 'pengambilans.history') active @endif">
                                <i class="nav-icon fas fa-history"></i>
                                <p>Riwayat</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pengambilans.create') }}" class="nav-link @if(Route::currentRouteName() == 'pengambilans.create') active @endif">
                                <i class="nav-icon fas fa-plus-circle"></i>
                                <p>Ajukan</p>
                            </a>
                        </li>
                    @endif
                </ul>

                <!-- Logout Section -->
                <div style="margin-top: 30px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.2);">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link" style="width: 100%; text-align: left; border: none; background: none; color: rgba(255,255,255,0.8); padding: 12px 20px; cursor: pointer; margin: 0; display: flex; align-items: center; gap: 12px;">
                            <i class="nav-icon fas fa-sign-out-alt" style="margin-right: 0;"></i>
                            <p style="margin: 0;">Logout</p>
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="alert-heading"><i class="fas fa-exclamation-circle mr-2"></i>Terjadi Kesalahan</h4>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-block"><b>Version</b> 1.0.0</div>
        <strong>Copyright &copy; 2026 <a href="#">Sistem Inventaris</a>.</strong> All rights reserved.
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>

@yield('extra-js')
</body>
</html>
