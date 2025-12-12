<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            will-change: width, transform;
            transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        .sidebar-item {
            position: relative;
            transition: all 0.3s ease;
            transform: translateZ(0);
            backface-visibility: hidden;
        }

        .sidebar-collapsed .sidebar-item {
            min-width: 56px;
            margin: 0 8px 8px 8px;
        }
        
        .sidebar-item:hover:not(.active) {
            background-color: #f9fafb;
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            color: white;

        }
        
        .sidebar-item.active .icon-wrapper {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .sidebar-expanded {
            width: 260px;
        }
        
        .sidebar-collapsed {
            width: 100px;
        }
        
        .sidebar-collapsed .menu-text,
        .sidebar-collapsed .sidebar-item > div:last-child {
            opacity: 0;
            width: 0;
            height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden;
            position: absolute;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .sidebar-collapsed .sidebar-item {
            justify-content: center;
            padding: 12px 8px;
            border-radius: 12px;
        }
        
        .sidebar-collapsed .sidebar-item > div:first-child {
            margin: 0 auto;
        }
        
        .sidebar-expanded .menu-text {
            opacity: 1;
            width: auto;
            height: auto;
            position: relative;
            overflow: visible;
            transition: opacity 0.4s cubic-bezier(0.23, 1, 0.32, 1) 0.15s;
        }
        
        #toggleSidebar {
            position: absolute;
            right: -12px;
            top: 32px;
            background: white;
            border: 1px solid #e5e7eb;
            z-index: 15;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            color: #4b5563;
        }
        
        #toggleSidebar:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%);
            color: white;
            transform: rotate(180deg) scale(1.1);
        }
        
        header {
            height: 68px;
            padding: 0 1.5rem;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 767px) {
            #sidebar {
                display: none;
            }
        }

        .icon-wrapper {
            transition: all 0.3s ease;
        }

        .sidebar-item:hover .icon-wrapper {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- White Sidebar -->
        <div id="sidebar" class="hidden md:flex md:flex-shrink-0 sidebar sidebar-expanded bg-white border-r border-gray-200">
            <div class="flex flex-col w-full">
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between h-20 px-6 border-b border-gray-200">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-green-500 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-book-open text-white text-sm"></i>
                        </div>
                        <div class="ml-3 menu-text">
                            <span class="text-lg font-bold text-gray-800">BRMP</span>
                            <p class="text-xs text-blue-500">Buku Tamu</p>
                        </div>
                    </div>
                    <button id="toggleSidebar" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bars text-xs"></i>
                    </button>
                </div>
                
                <!-- Sidebar Content -->
                <div class="flex flex-col flex-grow px-3 py-4 overflow-y-auto custom-scrollbar">
                    <nav class="flex-1 space-y-1">
                        <a href="{{route('dashboard')}}" data-page="dashboard" class="sidebar-item active flex items-center px-3 py-3 text-sm font-medium rounded-lg">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                                <i class="fa-solid fa-dragon"></i>
                            </div>
                            <span class="ml-3 menu-text">Dashboard</span>
                        </a>
                        
                        <a href="{{route('admin.tamudata')}}" data-page="tamudata" class="sidebar-item flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="ml-3 menu-text">Data Tamu</span>
                        </a>
                        
                        <a href="{{route('admin.datakepuasan')}}" data-page="datakepuasan" class="sidebar-item flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="ml-3 menu-text">Data Kepuasan</span>
                        </a>
                        
                        <a href="{{route('keperluan.index')}}" data-page="keperluan" class="sidebar-item flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                                <i class="fa-solid fa-street-view"></i>
                            </div>
                            <span class="ml-3 menu-text">Data Keperluan</span>
                        </a>
                        
                        <a href="{{route('bertemu.index')}}" data-page="bertemu" class="sidebar-item flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <span class="ml-3 menu-text">Pegawai</span>
                        </a>
                        
                        <a href="{{route('unit.index')}}" data-page="unit" class="sidebar-item flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                               <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <span class="ml-3 menu-text">Unit Kerja</span>
                        </a>
                        
                        <div class="my-4 border-t border-gray-200"></div>
                        
                        <a href="#" data-page="settings" class="sidebar-item flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                            <div class="w-8 h-8 flex items-center justify-center icon-wrapper">
                                <i class="fas fa-cog"></i>
                            </div>
                            <span class="ml-3 menu-text">Settings</span>
                        </a>
                    </nav>
                    
                    <!-- User Profile -->
                    <div class="mt-auto pt-4 border-t border-gray-200">
                        <div class="px-3 py-3 rounded-lg bg-gray-50">
                            <div class="flex items-center">
                                <div class="shrink-0">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-green-500 rounded-xl flex items-center justify-center text-white shadow-sm">
                                        <span class="text-sm font-bold">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ml-3 menu-text">
                                    <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name ?? 'Admin User' }}</p>
                                    <p class="text-xs text-gray-500">Administrator</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                                    @csrf
                                    <button type="submit" class="p-1 text-gray-500 hover:text-gray-700 rounded-lg hover:bg-gray-200">
                                        <i class="fas fa-sign-out-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <header class="flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200">
                <button id="mobileMenuBtn" class="md:hidden text-gray-600 hover:text-gray-900">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="flex items-center space-x-2 text-sm">
                    <i class="fas fa-home text-gray-400"></i>
                    <span class="text-gray-600">Dashboard</span>
                    <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                    <span class="text-gray-800 font-medium">@yield('breadcrumb', 'Overview')</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="flex items-center space-x-2 p-1 hover:bg-gray-100 rounded-lg">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-green-500 rounded-lg flex items-center justify-center text-white shadow-sm">
                                <span class="text-sm font-bold">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                            </div>
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name ?? 'Admin User' }}</p>
                            </div>
                        </button>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                @yield('header')

                <div class="dashboard-special-content">

        @yield('dashboard-content')
    </div>
                @yield('content')
            </main>
        </div>
    </div>


    <div id="mobileOverlay" class="fixed inset-0 bg-black/60 z-40 hidden md:hidden opacity-0 transition-opacity"></div>

    <div id="mobileSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white transform -translate-x-full transition-transform duration-300 md:hidden">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-green-500 rounded-xl flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-book-open text-white text-sm"></i>
                    </div>
                    <div class="ml-3">
                        <span class="text-lg font-bold text-gray-800">BRMP</span>
                    </div>
                </div>
                <button id="closeMobileMenu" class="p-1 text-gray-500 hover:text-gray-700 rounded-lg">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-3 custom-scrollbar">
                <nav class="space-y-1">
                    <a href="{{route('dashboard')}}" class="flex items-center px-3 py-3 text-sm font-medium rounded-lg bg-gray-100 text-gray-900">
                        <div class="w-8 h-8 flex items-center justify-center mr-3">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{route('admin.tamudata')}}" class="flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                        <div class="w-8 h-8 flex items-center justify-center mr-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Data Tamu</span>
                    </a>

                    <a href="{{route('admin.datakepuasan')}}" class="flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                        <div class="w-8 h-8 flex items-center justify-center mr-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Data Kepuasan</span>
                    </a>

                    <a href="{{route('keperluan.index')}}" class="flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                        <div class="w-8 h-8 flex items-center justify-center mr-3">
                            <i class="fa-solid fa-street-view"></i>
                        </div>
                        <span>Data Keperluan</span>
                    </a>

                    <a href="{{route('bertemu.index')}}" class="flex items-center px-3 py-3 text-sm font-medium text-gray-600 rounded-lg hover:bg-gray-100">
                        <div class="w-8 h-8 flex items-center justify-center mr-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Data Orang</span>
                    </a>
                    
                    
                    
                </nav>
            </div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const closeMobileMenu = document.getElementById('closeMobileMenu');

                if (toggleBtn) {
            toggleBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const isExpanded = sidebar.classList.contains('sidebar-expanded');
                
                if (isExpanded) {
                    sidebar.classList.remove('sidebar-expanded');
                    sidebar.classList.add('sidebar-collapsed');
                    toggleBtn.innerHTML = '<i class="fas fa-chevron-right text-xs"></i>';
                } else {
                    sidebar.classList.remove('sidebar-collapsed');
                    sidebar.classList.add('sidebar-expanded');
                    toggleBtn.innerHTML = '<i class="fas fa-chevron-left text-xs"></i>';
                }
                
                localStorage.setItem('sidebarCollapsed', !isExpanded);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedState = localStorage.getItem('sidebarCollapsed');
            
            if (savedState === 'true') {
                sidebar.classList.add('sidebar-collapsed');
                sidebar.classList.remove('sidebar-expanded');
                if (toggleBtn) toggleBtn.innerHTML = '<i class="fas fa-chevron-right text-xs"></i>';
            }
        });
        

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileSidebar.classList.remove('-translate-x-full');
                mobileOverlay.classList.remove('hidden');
                setTimeout(() => mobileOverlay.classList.remove('opacity-0'), 10);
            });
        }
        
        if (closeMobileMenu) {
            closeMobileMenu.addEventListener('click', closeMobileMenuFunction);
        }
        
        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', closeMobileMenuFunction);
        }
        
        function closeMobileMenuFunction() {
            mobileOverlay.classList.add('opacity-0');
            mobileSidebar.classList.add('-translate-x-full');
            setTimeout(() => mobileOverlay.classList.add('hidden'), 300);
        }
        

        function setActiveNavItem() {
            const navItems = document.querySelectorAll('.sidebar-item[data-page]');
            const currentPath = window.location.pathname;
            
            navItems.forEach(item => {
                item.classList.remove('active');
                const page = item.getAttribute('data-page');
                
                if (currentPath.includes(page) || 
                    (page === 'dashboard' && (currentPath === '/' || currentPath.includes('dashboard')))) {
                    item.classList.add('active');
                }
            });
        }
        
        setActiveNavItem();
    </script>
    
    @stack('scripts')
</body>
</html>