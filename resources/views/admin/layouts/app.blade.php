<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '管理画面') | 婚活教習所</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        .admin-sidebar-bg {
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
        }
        .admin-primary-green {
            background-color: #10b981;
        }
        .admin-primary-green:hover {
            background-color: #059669;
        }
        .admin-secondary-green {
            background-color: #d1fae5;
            color: #065f46;
        }
        .admin-accent-green {
            background-color: #6ee7b7;
            color: #064e3b;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 admin-sidebar-bg text-white flex-shrink-0">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 admin-primary-green rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-heart text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">婚活教習所</h1>
                        <p class="text-sm text-gray-400">管理画面</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-6">
                <div class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">
                    メニュー
                </div>
                
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white border-r-4 border-green-500' : '' }}">
                    <i class="fas fa-chart-line mr-3 w-5"></i>
                    <span>ダッシュボード</span>
                </a>

                <!-- Content Management -->
                <div class="mt-8">
                    <div class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">
                        コンテンツ管理
                    </div>
                    
                    <a href="{{ route('admin.seminars.index') }}" 
                       class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.seminars.*') ? 'bg-gray-700 text-white border-r-4 border-green-500' : '' }}">
                        <i class="fas fa-graduation-cap mr-3 w-5"></i>
                        <span>講座管理</span>
                    </a>
                    
                    
                    <a href="{{ route('admin.instructors.index') }}" 
                       class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.instructors.*') ? 'bg-gray-700 text-white border-r-4 border-green-500' : '' }}">
                        <i class="fas fa-users mr-3 w-5"></i>
                        <span>講師管理</span>
                    </a>
                    
                    <a href="{{ route('admin.reviews.index') }}" 
                       class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-gray-700 text-white border-r-4 border-green-500' : '' }}">
                        <i class="fas fa-star mr-3 w-5"></i>
                        <span>受講者の声</span>
                    </a>

                    <a href="{{ route('admin.bookings.index') }}" 
                       class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.bookings.*') ? 'bg-gray-700 text-white border-r-4 border-green-500' : '' }}">
                        <i class="fas fa-calendar-check mr-3 w-5"></i>
                        <span>予約管理</span>
                    </a>
                </div>

                <!-- User Management -->
                <div class="mt-8">
                    <div class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">
                        ユーザー管理
                    </div>
                    
                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-gray-700 text-white border-r-4 border-green-500' : '' }}">
                        <i class="fas fa-user-friends mr-3 w-5"></i>
                        <span>会員管理</span>
                    </a>
                </div>

                <!-- Site Preview -->
                <div class="mt-8">
                    <div class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">
                        プレビュー
                    </div>
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition-colors">
                        <i class="fas fa-external-link-alt mr-3 w-5"></i>
                        <span>サイトトップ</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'ダッシュボード')</h2>
                        @if(isset($breadcrumb))
                            <nav class="text-sm mt-1">
                                <ol class="flex items-center space-x-2 text-gray-500">
                                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">管理画面</a></li>
                                    @foreach($breadcrumb as $item)
                                        <li class="flex items-center">
                                            <i class="fas fa-chevron-right mx-2 text-xs"></i>
                                            @if(isset($item['url']))
                                                <a href="{{ $item['url'] }}" class="hover:text-gray-700">{{ $item['title'] }}</a>
                                            @else
                                                <span class="text-gray-800">{{ $item['title'] }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </nav>
                        @endif
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-clock mr-1"></i>
                            {{ now()->format('Y年m月d日 H:i') }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>