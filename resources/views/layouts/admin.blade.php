\<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration LumiEyes')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7fafc;
            color: #1a202c;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 250px;
            background: linear-gradient(180deg, #1a202c 0%, #2d3748 100%);
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h2 {
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-brand h2 i {
            color: #667eea;
        }

        .sidebar-user {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-user .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .sidebar-user .user-info {
            flex: 1;
        }

        .sidebar-user .user-info .name {
            font-weight: 600;
            font-size: 14px;
        }

        .sidebar-user .user-info .role {
            font-size: 12px;
            opacity: 0.7;
        }

        .sidebar-nav {
            padding: 15px 0;
        }

        .sidebar-nav .nav-section {
            padding: 5px 20px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
            margin-top: 15px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #667eea;
        }

        .sidebar-nav a i {
            width: 20px;
            text-align: center;
        }

        /* Main content */
        .admin-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }

        .admin-topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .admin-topbar .page-title {
            font-size: 18px;
            font-weight: 600;
        }

        .admin-topbar .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-topbar .user-menu a {
            color: #4a5568;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .admin-topbar .user-menu a:hover {
            color: #667eea;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 60px;
            }

            .admin-sidebar .sidebar-brand h2 span,
            .admin-sidebar .sidebar-user .user-info,
            .admin-sidebar .sidebar-nav a span,
            .admin-sidebar .sidebar-nav .nav-section {
                display: none;
            }

            .admin-sidebar .sidebar-brand h2 {
                justify-content: center;
            }

            .admin-sidebar .sidebar-user {
                justify-content: center;
            }

            .admin-sidebar .sidebar-nav a {
                justify-content: center;
                padding: 12px;
            }

            .admin-content {
                margin-left: 60px;
            }

            .admin-topbar {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <h2>
                    <i class="fas fa-eye"></i>
                    <span>LumiEyes</span>
                </h2>
            </div>

            <div class="sidebar-user">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div class="user-info">
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="role">{{ Auth::user()->role->display_name ?? 'Administrateur' }}</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">Menu Principal</div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
                <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>Rôles</span>
                </a>

                <div class="nav-section">Gestion</div>
                <a href="{{ route('patients.index') }}">
                    <i class="fas fa-user-injured"></i>
                    <span>Patients</span>
                </a>
                <a href="#">
                    <i class="fas fa-calendar-check"></i>
                    <span>Consultations</span>
                </a>
                <a href="#">
                    <i class="fas fa-file-medical-alt"></i>
                    <span>Rapports</span>
                </a>

                <div class="nav-section">Paramètres</div>
                <a href="#">
                    <i class="fas fa-cog"></i>
                    <span>Configuration</span>
                </a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </nav>
        </aside>

        <!-- Content -->
        <main class="admin-content">
            <div class="admin-topbar">
                <div class="page-title">@yield('title')</div>
                <div class="user-menu">
                    <a href="{{ route('home') }}" title="Retour au site">
                        <i class="fas fa-globe"></i>
                    </a>
                    <a href="#" title="Notifications">
                        <i class="fas fa-bell"></i>
                    </a>
                    <a href="{{ route('profile.edit') }}" title="Mon profil">
                        <i class="fas fa-user"></i>
                    </a>
                </div>
            </div>

            @yield('content')
        </main>
    </div>
</body>
</html>