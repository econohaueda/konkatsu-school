<!-- グローバルヘッダー -->
<header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="text-2xl font-bold text-konkatsu-primary">
                    <i class="fas fa-graduation-cap mr-2"></i>
                    <a href="{{ url('/') }}" class="hover:opacity-80 transition-opacity">婚活教習所</a>
                </div>
                <nav class="hidden md:flex space-x-6 ml-8">
                    <a href="{{ route('seminars.index') }}" 
                       class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('seminars.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                        講座・イベント
                    </a>
                    <a href="{{ route('instructors.index') }}" 
                       class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('instructors.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                        講師紹介
                    </a>
                    <a href="{{ route('testimonials.index') }}" 
                       class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('testimonials.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                        卒業生の声
                    </a>
                    <a href="{{ route('about.index') }}" 
                       class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('about.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                        当サイトについて
                    </a>
                </nav>
            </div>
            
            <!-- ハンバーガーメニュー（モバイル用） -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-700 hover:text-konkatsu-primary transition-colors">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- ユーザーメニュー -->
            <div class="flex items-center space-x-4">
                @auth
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-konkatsu-primary">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span>{{ Auth::user()->name }}さん</span>
                            <i class="fas fa-chevron-down text-sm"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="{{ route('mypage') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">
                                <i class="fas fa-user mr-2"></i>マイページ
                            </a>
                            <a href="{{ route('mypage.scores') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">
                                <i class="fas fa-chart-line mr-2"></i>スコア履歴
                            </a>
                            <a href="{{ route('mypage.bookings') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">
                                <i class="fas fa-calendar-check mr-2"></i>受講履歴
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i>ログアウト
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="bg-konkatsu-primary text-white px-6 py-2 rounded-full hover:bg-blue-700 transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>ログイン
                    </a>
                    <a href="{{ route('register') }}" class="bg-konkatsu-secondary text-white px-6 py-2 rounded-full hover:bg-pink-700 transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>会員登録
                    </a>
                @endauth
            </div>
        </div>
    </div>
        
        <!-- モバイルメニュー -->
        <div id="mobile-menu" class="hidden md:hidden mt-4 border-t border-gray-200 pt-4">
            <div class="space-y-2">
                <a href="{{ route('seminars.index') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                    <i class="fas fa-graduation-cap mr-2"></i>講座・イベント
                </a>
                <a href="{{ route('instructors.index') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>講師紹介
                </a>
                <a href="{{ route('testimonials.index') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                    <i class="fas fa-comments mr-2"></i>卒業生の声
                </a>
                <a href="{{ route('about.index') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                    <i class="fas fa-info-circle mr-2"></i>当サイトについて
                </a>
                
                @auth
                    <hr class="my-3">
                    <a href="{{ route('mypage') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                        <i class="fas fa-user mr-2"></i>マイページ
                    </a>
                    <a href="{{ route('mypage.bookings') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                        <i class="fas fa-calendar-check mr-2"></i>受講履歴
                    </a>
                    <a href="{{ route('mypage.scores') }}" class="block py-2 text-gray-700 hover:text-konkatsu-primary font-medium transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>スコア履歴
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 text-red-600 hover:text-red-800 font-medium transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>ログアウト
                        </button>
                    </form>
                @else
                    <hr class="my-3">
                    <a href="{{ route('login') }}" class="block py-2 mb-2 bg-konkatsu-primary text-white text-center rounded-full hover:bg-blue-700 transition-colors font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>ログイン
                    </a>
                    <a href="{{ route('register') }}" class="block py-2 bg-konkatsu-secondary text-white text-center rounded-full hover:bg-pink-700 transition-colors font-medium">
                        <i class="fas fa-user-plus mr-2"></i>会員登録
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
    // モバイルメニューの切り替え
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        }
    });
</script>