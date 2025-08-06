<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/1.png') }}" type="image/x-icon">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .gradient-text {
            background: linear-gradient(135deg, #008fc0 0%, #255467 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, #70faff 0%, #008fc0 100%);
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5ce8f3 0%, #006d91 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(112, 250, 255, 0.4);
        }

        .btn-secondary {
            background: #6b7280;
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(75, 85, 99, 0.4);
        }

        .btn-danger {
            background: #ef4444;
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .btn-success {
            background: #10b981;
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-edit {
            color: #70faff;
            transition: all 0.3s ease;
            transform: scale(1);
            display: inline-block;
            vertical-align: middle;
            text-decoration: none;
        }

        .btn-edit:hover {
            color: #008fc0;
            transform: scale(1.2);
            filter: drop-shadow(0 0 8px rgba(112, 250, 255, 0.6));
        }

        .btn-delete {
            color: #f87171;
            transition: all 0.3s ease;
            transform: scale(1);
            background: none;
            border: none;
            cursor: pointer;
            display: inline-block;
            vertical-align: baseline;
            padding: 0;
            margin: 0;
            margin-top: 15px;
        }

        .btn-delete:hover {
            color: #ef4444;
            transform: scale(1.2);
            filter: drop-shadow(0 0 8px rgba(248, 113, 113, 0.6));
        }

        .btn-status {
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .btn-status:hover {
            transform: translateY(-1px);
            filter: brightness(1.1);
        }

        .nav-link-hover {
            transition: all 0.3s ease;
            transform: translateX(0);
        }

        .nav-link-hover:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.1);
        }

        .quick-action-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translateY(0) scale(1);
        }

        .quick-action-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .add-project-btn {
            position: relative;
            overflow: hidden;
        }

        .add-project-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .add-project-btn:hover::before {
            left: 100%;
        }

        .plus-icon {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            color: #70faff;
        }

        .add-project-btn:hover .plus-icon {
            transform: rotate(180deg) scale(1.2);
            color: #008fc0;
            filter: drop-shadow(0 0 8px rgba(112, 250, 255, 0.6));
        }

        .add-project-btn:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding-top: 64px !important;
            }
        }

        .main-content {
            margin-left: 256px;
            padding-top: 64px;
            transition: margin-left 0.3s ease;
        }

        @media (min-width: 768px) {
            .main-content {
                margin-left: 256px;
                padding-top: 64px;
            }
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            padding: 16px 24px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(0);
        }

        .toast.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .toast.error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .logo-admin {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .logo-admin img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body class="text-white" style="background: linear-gradient(135deg, #70faff 0%, #008fc0 50%, #255467 100%); background-attachment: fixed;">

    <!-- Navigation -->
    <nav class="glass border-b fixed top-0 left-0 right-0 z-50" style="border-color: rgba(255, 255, 255, 0.2);">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="logo-admin">
                        <img src="{{ asset('assets/transparent-logoaj.png') }}" alt="Akademi Juara Logo">
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold gradient-text">
                        Admin Panel
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('home') }}" target="_blank" class="text-gray-200 hover:text-white transition-colors">
                            <i class="fas fa-external-link-alt mr-1"></i>
                            Lihat Website
                        </a>
                        <div class="text-gray-200">
                            <i class="fas fa-user mr-1"></i>
                            {{ session('admin_name', 'Administrator') }}
                        </div>
                        <a href="{{ route('admin.logout') }}" class="text-red-300 hover:text-red-200 transition-colors">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            Logout
                        </a>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button id="mobileMenuToggle" class="md:hidden text-xl hover:text-blue-300 transition-colors">
                        <i class="fas fa-bars" id="menuIcon"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenuOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed left-0 top-16 bottom-0 w-64 glass z-50 transform -translate-x-full transition-transform duration-300 md:hidden">
        <div class="p-6">
            <!-- Mobile User Info -->
            <div class="mb-6 pb-4 border-b border-gray-300 border-opacity-30">
                <div class="text-gray-200 mb-2">
                    <i class="fas fa-user mr-2"></i>
                    {{ session('admin_name', 'Administrator') }}
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('home') }}" target="_blank" class="text-sm text-gray-300 hover:text-white transition-colors">
                        <i class="fas fa-external-link-alt mr-1"></i>
                        Lihat Website
                    </a>
                    <a href="{{ route('admin.logout') }}" class="text-sm text-red-300 hover:text-red-200 transition-colors">
                        <i class="fas fa-sign-out-alt mr-1"></i>
                        Logout
                    </a>
                </div>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link-hover flex items-center px-4 py-3 text-gray-200 hover:text-white rounded-lg transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-white bg-opacity-10 text-white' : '' }}">
                    <i class="fas fa-home mr-3"></i>
                    Dashboard
                </a>

                <hr class="my-4 border-gray-300 border-opacity-30">

                <a href="{{ route('home') }}" target="_blank" class="nav-link-hover flex items-center px-4 py-3 text-gray-200 hover:text-white rounded-lg transition-all duration-300">
                    <i class="fas fa-external-link-alt mr-3"></i>
                    Lihat Website
                </a>
            </nav>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="hidden md:block fixed left-0 top-16 bottom-0 w-64 glass z-30">
        <div class="p-6">
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link-hover flex items-center px-4 py-3 text-gray-200 hover:text-white rounded-lg transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-white bg-opacity-10 text-white' : '' }}">
                    <i class="fas fa-home mr-3"></i>
                    Dashboard
                </a>

                <hr class="my-4 border-gray-300 border-opacity-30">

                <a href="{{ route('home') }}" target="_blank" class="nav-link-hover flex items-center px-4 py-3 text-gray-200 hover:text-white rounded-lg transition-all duration-300">
                    <i class="fas fa-external-link-alt mr-3"></i>
                    Lihat Website
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content min-h-screen">
        @yield('content')
    </main>

    <!-- Toast Notification Container -->
    <div id="toastContainer"></div>

    <script>
        // Mobile menu toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
            const menuIcon = document.getElementById('menuIcon');

            if (mobileMenuToggle && mobileMenu) {
                mobileMenuToggle.addEventListener('click', function() {
                    const isMenuOpen = !mobileMenu.classList.contains('-translate-x-full');

                    if (isMenuOpen) {
                        closeMobileMenu();
                    } else {
                        openMobileMenu();
                    }
                });

                mobileMenuOverlay.addEventListener('click', function() {
                    closeMobileMenu();
                });

                const mobileNavLinks = mobileMenu.querySelectorAll('a');
                mobileNavLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        closeMobileMenu();
                    });
                });

                function openMobileMenu() {
                    mobileMenu.classList.remove('-translate-x-full');
                    mobileMenuOverlay.classList.remove('hidden');
                    menuIcon.className = 'fas fa-times';
                    document.body.style.overflow = 'hidden';
                }

                function closeMobileMenu() {
                    mobileMenu.classList.add('-translate-x-full');
                    mobileMenuOverlay.classList.add('hidden');
                    menuIcon.className = 'fas fa-bars';
                    document.body.style.overflow = '';
                }

                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 768) {
                        closeMobileMenu();
                    }
                });
            }
        });

        // Toast notification function
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                ${message}
            `;

            document.getElementById('toastContainer').appendChild(toast);

            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 4000);
        }

        // Auto-show session messages
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                showToast('{{ session('success') }}', 'success');
            });
        @endif

        @if(session('error'))
            document.addEventListener('DOMContentLoaded', function() {
                showToast('{{ session('error') }}', 'error');
            });
        @endif
    </script>
</body>
</html>
