<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'マイページ') - 婚活教習所</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'japanese': ['Noto Sans JP', 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', 'Meiryo', 'sans-serif'],
                    },
                    colors: {
                        'konkatsu': {
                            'primary': '#6366f1',
                            'primary-variant': '#4f46e5',
                            'secondary': '#ec4899',
                            'secondary-variant': '#db2777',
                            'background': '#f8fafc',
                            'surface': '#ffffff',
                            'error': '#ef4444',
                            'on-primary': '#ffffff',
                            'on-secondary': '#ffffff',
                            'on-background': '#1e293b',
                            'on-surface': '#1e293b',
                            'on-surface-variant': '#64748b',
                            'on-error': '#ffffff',
                        }
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>
<body class="font-japanese bg-konkatsu-background min-h-screen">
    <!-- ヘッダー -->
    <header class="bg-gradient-to-r from-konkatsu-surface to-slate-50 shadow-lg sticky top-0 z-30 backdrop-blur-sm border-b border-slate-200/60">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="group flex items-center space-x-3 p-2 rounded-lg hover:bg-white/50 transition-all duration-300">
                        <div class="w-10 h-10 bg-gradient-to-br from-konkatsu-primary to-konkatsu-secondary rounded-lg flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow">
                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-konkatsu-on-surface">婚活教習所</h1>
                            <p class="text-xs text-konkatsu-on-surface-variant hidden lg:block">Marriage Training School</p>
                        </div>
                    </a>
                    <div class="hidden md:flex items-center space-x-2 bg-white/60 rounded-full px-4 py-2 border border-slate-200/60">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-sm font-medium text-konkatsu-on-surface-variant">@yield('page-title', 'マイページ')</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- 通知アイコン -->
                    <button class="relative p-2 rounded-full hover:bg-white/50 transition-colors">
                        <i class="fas fa-bell text-konkatsu-on-surface-variant text-lg"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-konkatsu-secondary rounded-full text-xs text-white flex items-center justify-center">2</span>
                    </button>
                    
                    <!-- ユーザーメニュー -->
                    <div class="flex items-center space-x-3 bg-white/60 rounded-full px-4 py-2 border border-slate-200/60">
                        <div class="w-8 h-8 bg-gradient-to-br from-konkatsu-primary to-konkatsu-secondary rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-semibold">{{ substr(($user->name ?? Auth::user()->name), 0, 1) }}</span>
                        </div>
                        <span class="text-sm font-medium text-konkatsu-on-surface hidden sm:block">{{ $user->name ?? Auth::user()->name }}さん</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-konkatsu-on-surface-variant hover:text-konkatsu-primary transition-colors p-1">
                                <i class="fas fa-sign-out-alt text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ナビゲーション -->
    <nav class="bg-white/80 backdrop-blur-sm shadow-sm border-b border-slate-200/60 mb-8 sticky top-20 z-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <!-- デスクトップナビゲーション -->
            <div class="hidden md:flex items-center justify-center space-x-2 py-4">
                <div class="flex bg-slate-100/80 rounded-2xl p-2 space-x-1">
                    <a href="{{ route('mypage') }}" 
                       class="group relative flex items-center space-x-2 px-6 py-3 rounded-xl font-medium text-sm transition-all duration-300 {{ request()->routeIs('mypage') ? 'bg-white text-konkatsu-primary shadow-lg shadow-konkatsu-primary/20' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-white/60' }}">
                        <i class="fas fa-home text-base {{ request()->routeIs('mypage') ? 'text-konkatsu-primary' : 'text-konkatsu-on-surface-variant' }}"></i>
                        <span>概要</span>
                        @if(request()->routeIs('mypage'))
                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-konkatsu-primary rounded-full"></div>
                        @endif
                    </a>
                    <a href="{{ route('mypage.scores') }}" 
                       class="group relative flex items-center space-x-2 px-6 py-3 rounded-xl font-medium text-sm transition-all duration-300 {{ request()->routeIs('mypage.scores') ? 'bg-white text-konkatsu-primary shadow-lg shadow-konkatsu-primary/20' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-white/60' }}">
                        <i class="fas fa-chart-line text-base {{ request()->routeIs('mypage.scores') ? 'text-konkatsu-primary' : 'text-konkatsu-on-surface-variant' }}"></i>
                        <span>スコア履歴</span>
                        @if(request()->routeIs('mypage.scores'))
                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-konkatsu-primary rounded-full"></div>
                        @endif
                    </a>
                    <a href="{{ route('mypage.bookings') }}" 
                       class="group relative flex items-center space-x-2 px-6 py-3 rounded-xl font-medium text-sm transition-all duration-300 {{ request()->routeIs('mypage.bookings') ? 'bg-white text-konkatsu-primary shadow-lg shadow-konkatsu-primary/20' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-white/60' }}">
                        <i class="fas fa-calendar-check text-base {{ request()->routeIs('mypage.bookings') ? 'text-konkatsu-primary' : 'text-konkatsu-on-surface-variant' }}"></i>
                        <span>予約履歴</span>
                        @if(request()->routeIs('mypage.bookings'))
                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-konkatsu-primary rounded-full"></div>
                        @endif
                    </a>
                    <a href="{{ route('mypage.reports') }}" 
                       class="group relative flex items-center space-x-2 px-6 py-3 rounded-xl font-medium text-sm transition-all duration-300 {{ request()->routeIs('mypage.reports') ? 'bg-white text-konkatsu-primary shadow-lg shadow-konkatsu-primary/20' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-white/60' }}">
                        <i class="fas fa-file-alt text-base {{ request()->routeIs('mypage.reports') ? 'text-konkatsu-primary' : 'text-konkatsu-on-surface-variant' }}"></i>
                        <span>レポート</span>
                        @if(request()->routeIs('mypage.reports'))
                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-konkatsu-primary rounded-full"></div>
                        @endif
                    </a>
                </div>
            </div>

            <!-- モバイルナビゲーション -->
            <div class="md:hidden overflow-x-auto">
                <div class="flex space-x-1 py-3 min-w-max px-2">
                    <a href="{{ route('mypage') }}" 
                       class="flex flex-col items-center space-y-1 px-4 py-2 rounded-xl font-medium text-xs transition-all duration-300 min-w-0 {{ request()->routeIs('mypage') ? 'bg-konkatsu-primary text-white shadow-lg' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-slate-100' }}">
                        <i class="fas fa-home text-lg"></i>
                        <span class="whitespace-nowrap">概要</span>
                    </a>
                    <a href="{{ route('mypage.scores') }}" 
                       class="flex flex-col items-center space-y-1 px-4 py-2 rounded-xl font-medium text-xs transition-all duration-300 min-w-0 {{ request()->routeIs('mypage.scores') ? 'bg-konkatsu-primary text-white shadow-lg' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-slate-100' }}">
                        <i class="fas fa-chart-line text-lg"></i>
                        <span class="whitespace-nowrap">スコア履歴</span>
                    </a>
                    <a href="{{ route('mypage.bookings') }}" 
                       class="flex flex-col items-center space-y-1 px-4 py-2 rounded-xl font-medium text-xs transition-all duration-300 min-w-0 {{ request()->routeIs('mypage.bookings') ? 'bg-konkatsu-primary text-white shadow-lg' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-slate-100' }}">
                        <i class="fas fa-calendar-check text-lg"></i>
                        <span class="whitespace-nowrap">予約履歴</span>
                    </a>
                    <a href="{{ route('mypage.reports') }}" 
                       class="flex flex-col items-center space-y-1 px-4 py-2 rounded-xl font-medium text-xs transition-all duration-300 min-w-0 {{ request()->routeIs('mypage.reports') ? 'bg-konkatsu-primary text-white shadow-lg' : 'text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:bg-slate-100' }}">
                        <i class="fas fa-file-alt text-lg"></i>
                        <span class="whitespace-nowrap">レポート</span>
                    </a>
                </div>
            </div>
            </div>
        </div>
    </nav>

    <!-- メインコンテンツ -->
    <main class="container mx-auto px-4 sm:px-6 lg:px-8 pb-12 min-h-screen">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    <!-- フッタースペース -->
    <div class="h-20 bg-gradient-to-t from-konkatsu-background to-transparent"></div>

    @stack('scripts')
</body>
</html>