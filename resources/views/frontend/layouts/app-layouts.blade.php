<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#334155',
                            600: '#475569',
                            500: '#64748b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-collapse {
            width: 80px;
        }

        .sidebar-collapse .sidebar-item-text {
            display: none;
        }

        .sidebar-collapse .sidebar-item-icon {
            margin-right: 0;
        }

        .card-hover-effect:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .chart-container {
            height: 250px;
            background: linear-gradient(to right, #3b82f6, #6366f1);
            border-radius: 0.5rem;
            position: relative;
        }

        .chart-placeholder {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: rgba(255, 255, 255, 0.7);
            text-align: center;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-dark-900 text-gray-800 dark:text-gray-200 min-h-screen">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar"
            class="w-64 bg-dark-800 shadow-lg fixed h-full transition-all duration-300 ease-in-out flex-shrink-0">
            <div class="flex items-center justify-between p-4 border-b border-dark-700">
                <div class="flex items-center space-x-2">
                    <img class="w-20 rounded-4xl" src="{{ asset('img/logo-bg.png') }}" alt="">
                </div>
                <button id="sidebar-toggle" class="p-2 rounded-full hover:bg-dark-700">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <nav class="mt-6">
                <div class="px-2">
                    <div class="sidebar-item mb-4 active">
                        <a href="{{ route('admin-dashboard') }}"
                            class="flex items-center px-4 py-3 rounded-lg bg-dark-700 text-white">
                            <i class="fas fa-tachometer-alt sidebar-item-icon mr-3"></i>
                            <span class="sidebar-item-text">Dashboard</span>
                        </a>
                    </div>
                    <div class="sidebar-item mb-4">
                        <a href="{{ route('admin-keluhan') }}"
                            class="flex items-center px-4 py-3 rounded-lg bg-dark-700 text-white">
                            <i class="fas fa-users sidebar-item-icon mr-3"></i>
                            <span class="sidebar-item-text">keluhan</span>
                        </a>
                    </div>
                    {{-- <div class="sidebar-item mb-4">
                        <a href="{{ route('admin-laporan') }}"
                            class="flex items-center px-4 py-3 rounded-lg bg-dark-700 text-white">
                            <i class="fas fa-users sidebar-item-icon mr-3"></i>
                            <span class="sidebar-item-text">Laporan</span>
                        </a>
                    </div> --}}
                    <div class="sidebar-item mb-4">
                        <form action="{{ route('logout') }}"
                            class="flex items-center px-4 py-3 rounded-lg bg-dark-700 text-white method="POST">
                            @csrf
                            <button type="submit">
                                <i class="fas fa-cog sidebar-item-icon mr-3"></i>
                                <span class="sidebar-item-text">logout</span>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="absolute bottom-0 w-full border-t border-dark-700 p-4">
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User"
                            class="w-10 h-10 rounded-full">
                        <div class="ml-3">
                            <div class="text-sm font-medium">John Doe</div>
                            <div class="text-xs text-gray-400">Administrator</div>
                        </div>
                        <button class="ml-auto p-2 rounded-full hover:bg-dark-700">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden ml-64" id="main-content">
            <!-- Top Navigation -->
            <header class="bg-white dark:bg-dark-800 shadow-sm">
                <div class="flex items-center justify-between px-6 py-4">
                    <h1 class="text-2xl font-bold">Dashboard Overview</h1>
                    <div class="flex items-center space-x-4">
                        <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-3 right-3 h-2 w-2 rounded-full bg-red-500"></span>
                        </button>
                        <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-dark-700">
                            <i class="fas fa-envelope"></i>
                            <span class="absolute top-3 right-3 h-2 w-2 rounded-full bg-red-500"></span>
                        </button>
                        <div class="relative">
                            <button id="user-menu-button" class="flex items-center space-x-2">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User"
                                    class="w-8 h-8 rounded-full">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div id="user-menu-dropdown"
                                class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-dark-800 rounded-md shadow-lg py-1 z-50 border border-gray-200 dark:border-dark-700">
                                <a href="#"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-dark-700">Profile</a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-dark-700">Settings</a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-dark-700">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50 dark:bg-dark-900">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Simple JavaScript for toggle functionality (no dependencies)
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');

            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapse');
                mainContent.classList.toggle('ml-64');
                mainContent.classList.toggle('ml-20');
            });

            // Toggle user dropdown
            const userMenuButton = document.getElementById('user-menu-button');
            const userMenuDropdown = document.getElementById('user-menu-dropdown');

            userMenuButton.addEventListener('click', function() {
                userMenuDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!userMenuButton.contains(event.target) && !userMenuDropdown.contains(event.target)) {
                    userMenuDropdown.classList.add('hidden');
                }
            });
        });
    </script>
</body>

</html>
