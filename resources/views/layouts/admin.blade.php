<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '管理画面') | 婚活教習所</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'konkatsu-primary': '#dc2626',
                        'konkatsu-accent': '#b91c1c',
                        'konkatsu-secondary': '#fef2f2',
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        .bg-konkatsu-primary { background-color: #dc2626 !important; }
        .bg-konkatsu-accent { background-color: #b91c1c !important; }
        .bg-konkatsu-secondary { background-color: #fef2f2 !important; }
        .text-konkatsu-primary { color: #dc2626 !important; }
        .hover\:bg-konkatsu-accent:hover { background-color: #b91c1c !important; }
        .hover\:bg-konkatsu-primary:hover { background-color: #dc2626 !important; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-konkatsu-primary">
                        <i class="fas fa-heart mr-2"></i>
                        婚活教習所 管理画面
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-konkatsu-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-tachometer-alt mr-1"></i>
                        ダッシュボード
                    </a>

                    <!-- Seminars -->
                    <a href="{{ route('admin.seminars.index') }}" 
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.seminars.*') ? 'bg-konkatsu-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-chalkboard-teacher mr-1"></i>
                        セミナー
                    </a>

                    <!-- Schedules -->
                    <a href="{{ route('admin.schedules.index') }}" 
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.schedules.*') ? 'bg-konkatsu-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        スケジュール
                    </a>

                    <!-- Instructors -->
                    <a href="{{ route('admin.instructors.index') }}" 
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.instructors.*') ? 'bg-konkatsu-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-user-tie mr-1"></i>
                        講師
                    </a>

                    <!-- Bookings -->
                    <a href="{{ route('admin.bookings.index') }}" 
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.bookings.*') ? 'bg-konkatsu-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-calendar-check mr-1"></i>
                        予約管理
                    </a>

                    <!-- Reviews -->
                    <a href="{{ route('admin.reviews.index') }}" 
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.reviews.*') ? 'bg-konkatsu-primary text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-star mr-1"></i>
                        レビュー
                    </a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            ログアウト
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Flash Messages -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>