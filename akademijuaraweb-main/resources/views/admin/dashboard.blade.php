@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold gradient-text mb-2">Admin Dashboard</h1>
        <p class="text-gray-200">Selamat datang di panel admin Akademi Juara</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="glass p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300">Total Projects</p>
                    <p class="text-2xl font-bold text-white">{{ $totalProjects }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-project-diagram text-white"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300">Active Projects</p>
                    <p class="text-2xl font-bold text-white">{{ $activeProjects }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-green-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-white"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300">Total Members</p>
                    <p class="text-2xl font-bold text-white">150+</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-white"></i>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300">Mentors</p>
                    <p class="text-2xl font-bold text-white">10+</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-purple-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-white mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="glass quick-action-card p-6 rounded-xl cursor-pointer hover:bg-white hover:bg-opacity-10">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-plus text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Add Content</h3>
                    <p class="text-sm text-gray-300">Tambah konten baru</p>
                </div>
            </div>

            <div class="glass quick-action-card p-6 rounded-xl cursor-pointer hover:bg-white hover:bg-opacity-10">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-green-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-edit text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">Manage Content</h3>
                    <p class="text-sm text-gray-300">Kelola konten website</p>
                </div>
            </div>

            <div class="glass quick-action-card p-6 rounded-xl cursor-pointer hover:bg-white hover:bg-opacity-10">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">User Management</h3>
                    <p class="text-sm text-gray-300">Kelola pengguna</p>
                </div>
            </div>

            <a href="{{ route('home') }}" target="_blank" class="glass quick-action-card p-6 rounded-xl block">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-eye text-2xl text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">View Website</h3>
                    <p class="text-sm text-gray-300">Lihat halaman utama</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="glass p-8 rounded-xl text-center">
        <div class="mb-6">
            <img src="{{ asset('assets/1.png') }}" alt="Akademi Juara Logo" class="w-24 h-24 mx-auto rounded-full mb-4">
            <h2 class="text-2xl font-bold text-white mb-2">Selamat Datang di Admin Panel</h2>
            <p class="text-gray-300">Panel ini akan dikembangkan lebih lanjut untuk mengelola berbagai aspek website Akademi Juara</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="text-center">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full mx-auto mb-3 flex items-center justify-center">
                    <i class="fas fa-cogs text-white"></i>
                </div>
                <h4 class="font-semibold text-white mb-2">Konfigurasi Website</h4>
                <p class="text-sm text-gray-300">Atur pengaturan dan konfigurasi website</p>
            </div>
            
            <div class="text-center">
                <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-green-600 rounded-full mx-auto mb-3 flex items-center justify-center">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
                <h4 class="font-semibold text-white mb-2">Analytics & Reports</h4>
                <p class="text-sm text-gray-300">Lihat statistik dan laporan website</p>
            </div>
            
            <div class="text-center">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full mx-auto mb-3 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white"></i>
                </div>
                <h4 class="font-semibold text-white mb-2">Keamanan</h4>
                <p class="text-sm text-gray-300">Pantau dan kelola keamanan sistem</p>
            </div>
        </div>
    </div>

    <!-- Additional Info -->
    <div class="mt-8 text-center">
        <p class="text-gray-300 text-sm">
            <i class="fas fa-info-circle mr-1"></i>
            Panel admin ini dapat dikustomisasi sesuai kebutuhan pengelolaan website Akademi Juara
        </p>
    </div>
</div>
@endsection
