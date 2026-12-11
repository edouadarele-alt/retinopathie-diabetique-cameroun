<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'LumiEyes - Plateforme de Dépistage')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Sidebar CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>
    
    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <!-- Logo Section -->
        <div class="logo-section">
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <span>LumiEyes</span>
            </a>
        </div>
        
        <!-- Main Navigation -->
        <div class="nav-section">
            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('admin.analyses.index') }}" class="nav-link">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Analyses</span>
                </a>
                <a href="{{ route('patients.index') }}" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Patients</span>
                </a>
                <a href="{{ route('rapports.index') }}" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Rapports</span>
                </a>
                <a href="{{ route('settings') }}" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a>
            </div>
        </div>
        
        <!-- User Profile in Sidebar -->
        <div class="sidebar-profile">
            <div class="user-profile" id="userProfile">
                <div class="profile-avatar">
                    @php
                        $initials = '';
                        $nameParts = explode(' ', Auth::user()->name);
                        foreach($nameParts as $part) {
                            $initials .= strtoupper(substr($part, 0, 1));
                        }
                        echo $initials ?: strtoupper(substr(Auth::user()->name, 0, 1));
                    @endphp
                </div>
                <div class="profile-info">
                    <span class="profile-name">{{ Auth::user()->name }}</span>
                    <span class="profile-role">{{ Auth::user()->role }}</span>
                </div>
                <div class="dropdown-icon">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
            
            <!-- Dropdown Menu -->
            <div class="profile-dropdown-menu" id="profileDropdownMenu">
                <a href="{{ route('profile') }}" class="profile-dropdown-item">
                    <i class="fas fa-user"></i>
                    <span>Mon profil</span>
                </a>
                <div class="profile-dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="profile-dropdown-item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    
    <!-- Top Bar -->
    <div class="top-bar">
        <!-- Section gauche : Breadcrumb (nom de la page uniquement) -->
        <div class="top-bar-left">
            <div class="breadcrumb">
                <span class="page-name" id="pageName">
                    @hasSection('page_name')
                        @yield('page_name')
                    @else
                        @yield('title', 'Tableau de bord')
                    @endif
                </span>
            </div>
        </div>
        
        <!-- Section droite : Menu responsive + recherche + notifications -->
        <div class="top-bar-right">
            <!-- Menu hamburger -->
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <!-- Search Container -->
            <div class="search-container">
                <button class="search-icon-btn" id="searchIconBtn">
                    <i class="fas fa-search"></i>
                </button>
                <div class="search-bar" id="searchBar">
                    <i class="fas fa-search search-bar-icon"></i>
                    <input type="text" class="search-input" placeholder="Rechercher..." id="searchInput">
                </div>
            </div>
            
            <!-- Notification -->
            <div class="notification-wrapper">
                <div class="notification-icon" id="notificationIcon">
                    <i class="fas fa-bell"></i>
                    @if(($notificationCount = session('notifications_count', 0)) > 0)
                        <span class="notification-badge pulse" id="notificationBadge">{{ $notificationCount }}</span>
                    @endif
                </div>
                
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <div class="notification-title">Notifications</div>
                        @if(($notificationCount = session('notifications_count', 0)) > 0)
                            <button class="mark-read" id="markAllRead">Tout marquer comme lu</button>
                        @endif
                    </div>
                    <div class="notification-list" id="notificationList">
                        @if(session('notifications') && count(session('notifications')) > 0)
                            @foreach(session('notifications') as $notification)
                                <div class="notification-item {{ $notification['read'] ? '' : 'unread' }}">
                                    <div class="notification-icon-small">
                                        <i class="fas fa-{{ $notification['icon'] ?? 'bell' }}"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-message">{{ $notification['message'] }}</div>
                                        <div class="notification-time">{{ $notification['time'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="notification-item" style="justify-content: center; padding: 2rem;">
                                <div class="notification-content text-center">
                                    <div class="notification-message">Aucune notification</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if(($notificationCount = session('notifications_count', 0)) > 0)
                        <div class="notification-footer">
                            <a href="#" class="view-all">Voir toutes les notifications</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>
    
    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments DOM
            const userProfile = document.getElementById('userProfile');
            const profileDropdownMenu = document.getElementById('profileDropdownMenu');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const notificationIcon = document.getElementById('notificationIcon');
            const notificationDropdown = document.getElementById('notificationDropdown');
            const markAllReadBtn = document.getElementById('markAllRead');
            const searchIconBtn = document.getElementById('searchIconBtn');
            const searchBar = document.getElementById('searchBar');
            const searchInput = document.getElementById('searchInput');
            
            // Toggle profile dropdown menu
            if (userProfile && profileDropdownMenu) {
                userProfile.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileDropdownMenu.classList.toggle('show');
                });
                
                document.addEventListener('click', function(e) {
                    if (!userProfile.contains(e.target) && !profileDropdownMenu.contains(e.target)) {
                        profileDropdownMenu.classList.remove('show');
                    }
                });
            }
            
            // Mobile menu toggle
            if (mobileMenuBtn && sidebar && overlay) {
                mobileMenuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                    overlay.classList.toggle('show');
                });
                
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('show');
                });
                
                window.addEventListener('resize', function() {
                    if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
                        sidebar.classList.remove('open');
                        overlay.classList.remove('show');
                    }
                });
            }
            
            // Toggle search bar
            if (searchIconBtn && searchBar) {
                searchIconBtn.addEventListener('click', function() {
                    searchBar.classList.toggle('expanded');
                    if (searchBar.classList.contains('expanded') && searchInput) {
                        searchInput.focus();
                    }
                });
                
                document.addEventListener('click', function(e) {
                    if (!searchIconBtn.contains(e.target) && !searchBar.contains(e.target)) {
                        searchBar.classList.remove('expanded');
                    }
                });
                
                if (searchBar) {
                    searchBar.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            }
            
            // Notification toggle
            if (notificationIcon && notificationDropdown) {
                notificationIcon.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('show');
                });
                
                document.addEventListener('click', function(e) {
                    if (!notificationIcon.contains(e.target) && !notificationDropdown.contains(e.target)) {
                        notificationDropdown.classList.remove('show');
                    }
                });
            }
            
            // Mark all notifications as read
            if (markAllReadBtn) {
                markAllReadBtn.addEventListener('click', function() {
                    fetch('{{ route("notifications.markAllRead") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const items = document.querySelectorAll('.notification-item');
                            items.forEach(item => {
                                item.classList.remove('unread');
                            });
                            
                            const notificationBadge = document.getElementById('notificationBadge');
                            if (notificationBadge) {
                                notificationBadge.style.display = 'none';
                            }
                            
                            markAllReadBtn.style.display = 'none';
                        }
                    });
                });
            }
            
            // Set active nav link based on current URL
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href && (currentPath === href || (href !== '/' && currentPath.startsWith(href)))) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            
            // Mettre à jour le nom de la page dans le breadcrumb
            function updatePageName() {
                const activeLink = document.querySelector('.nav-link.active');
                const pageNameSpan = document.getElementById('pageName');
                
                if (activeLink && pageNameSpan) {
                    const linkText = activeLink.querySelector('span');
                    if (linkText) {
                        pageNameSpan.textContent = linkText.textContent;
                    }
                }
            }
            
            setTimeout(updatePageName, 100);
            
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === 'class') {
                        updatePageName();
                    }
                });
            });
            
            navLinks.forEach(link => {
                observer.observe(link, { attributes: true });
            });
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    profileDropdownMenu.classList.remove('show');
                    notificationDropdown.classList.remove('show');
                    searchBar.classList.remove('expanded');
                }
            });

            
            // Fonctions globales pour le thème
            function setGlobalTheme(theme) {
                localStorage.setItem('lumieyes_theme', theme);
                
                let isDark = false;
                if (theme === 'dark') isDark = true;
                else if (theme === 'auto') isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                
                if (isDark) {
                    document.body.classList.add('dark-mode');
                } else {
                    document.body.classList.remove('dark-mode');
                }
                
                // Déclencher un événement personnalisé
                window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: theme, isDark: isDark } }));
            }
            
            // Charger le thème au chargement
            function loadGlobalTheme() {
                const savedTheme = localStorage.getItem('lumieyes_theme') || 'light';
                setGlobalTheme(savedTheme);
            }
            
            // Exposer globalement
            window.setGlobalTheme = setGlobalTheme;
            window.loadGlobalTheme = loadGlobalTheme;
            
            // Charger
            loadGlobalTheme();
            
            // Écouter les changements système
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                const savedTheme = localStorage.getItem('lumieyes_theme');
                if (savedTheme === 'auto') {
                    setGlobalTheme('auto');
                }
            });

        });
    </script>
    
    @stack('scripts')
</body>
</html>