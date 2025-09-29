<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>予約履歴 - 婚活教習所</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'japanese': ['Noto Sans JP', 'sans-serif']
                    },
                    colors: {
                        'konkatsu': {
                            'primary': '#2563eb',
                            'secondary': '#ec4899',
                            'accent': '#10b981',
                            'warm': '#f59e0b'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="font-japanese bg-konkatsu-background min-h-screen">
    <!-- ヘッダー -->
    <header class="bg-konkatsu-surface shadow-sm sticky top-0 z-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-konkatsu-primary flex items-center">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        <span>婚活教習所</span>
                    </a>
                    <span class="text-gray-500 hidden sm:block">|</span>
                    <span class="text-lg text-konkatsu-on-surface-variant hidden sm:block">予約履歴</span>
                </div>
                <div class="flex items-center space-x-6">
                    <span class="text-sm text-konkatsu-on-surface-variant hidden sm:block">{{ $user->name }}さん</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-konkatsu-on-surface-variant hover:text-konkatsu-primary transition-colors text-sm font-medium flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i>ログアウト
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- ナビゲーション -->
    <nav class="bg-konkatsu-surface border-b border-gray-200">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-2 sm:space-x-8 -mb-px">
                <a href="{{ route('mypage') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-home mr-2"></i>概要
                </a>
                <a href="{{ route('mypage.scores') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-chart-line mr-2"></i>スコア履歴
                </a>
                <a href="{{ route('mypage.bookings') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-konkatsu-primary text-sm font-medium text-konkatsu-primary">
                    <i class="fas fa-calendar-check mr-2"></i>予約履歴
                </a>
                <a href="{{ route('mypage.reports') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-file-alt mr-2"></i>レポート
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- ページタイトル -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">予約履歴</h1>
                <p class="text-gray-600">セミナーとイベントの予約状況を確認できます。</p>
            </div>

            <!-- 統計情報 -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-konkatsu-primary rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar text-white text-sm"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">総予約数</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $bookings->total() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-konkatsu-accent rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-white text-sm"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">参加済み</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $bookings->where('status', 'completed')->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-konkatsu-warm rounded-full flex items-center justify-center">
                                <i class="fas fa-clock text-white text-sm"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">予約中</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $bookings->whereIn('status', ['confirmed', 'pending'])->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 予約履歴リスト -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">
                        <i class="fas fa-list text-konkatsu-primary mr-2"></i>予約履歴
                    </h2>
                </div>
                
                @if($bookings->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($bookings as $booking)
                    <div class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-4">
                                    <!-- ステータスバッジ -->
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($booking->status === 'confirmed') bg-blue-100 text-blue-800
                                        @elseif($booking->status === 'completed') bg-green-100 text-green-800
                                        @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        @if($booking->status === 'confirmed') 
                                            <i class="fas fa-check-circle mr-1"></i>確定
                                        @elseif($booking->status === 'completed')
                                            <i class="fas fa-star mr-1"></i>参加済み
                                        @elseif($booking->status === 'cancelled')
                                            <i class="fas fa-times-circle mr-1"></i>キャンセル
                                        @else
                                            <i class="fas fa-clock mr-1"></i>{{ $booking->status }}
                                        @endif
                                    </span>
                                    
                                    <!-- セミナー情報 -->
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900">
                                            <a href="{{ route('seminars.show', $booking->seminar) }}" class="hover:text-konkatsu-primary transition-colors">
                                                {{ $booking->seminar->title }}
                                            </a>
                                        </h3>
                                        <div class="mt-1 text-sm text-gray-600 space-y-1">
                                            @if($booking->schedule)
                                            <div class="flex items-center">
                                                <i class="fas fa-calendar-alt mr-2 text-konkatsu-primary w-4"></i>
                                                <span>{{ $booking->schedule->start_datetime ? \Carbon\Carbon::parse($booking->schedule->start_datetime)->format('Y年m月d日 H:i') : '日時未定' }}</span>
                                            </div>
                                            @if($booking->schedule->venue)
                                            <div class="flex items-center">
                                                <i class="fas fa-map-marker-alt mr-2 text-konkatsu-primary w-4"></i>
                                                <span>{{ $booking->schedule->venue->name }}</span>
                                            </div>
                                            @endif
                                            @if($booking->schedule->instructor)
                                            <div class="flex items-center">
                                                <i class="fas fa-user-tie mr-2 text-konkatsu-primary w-4"></i>
                                                <span>{{ $booking->schedule->instructor->name }}</span>
                                            </div>
                                            @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 予約日時 -->
                            <div class="text-right">
                                <div class="text-sm text-gray-500">予約日</div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $booking->created_at->format('Y/m/d') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- ページネーション -->
                @if($bookings->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $bookings->links() }}
                </div>
                @endif
                
                @else
                <!-- 予約がない場合 -->
                <div class="p-12 text-center">
                    <div class="text-gray-500">
                        <i class="fas fa-calendar-plus text-6xl mb-6 opacity-50"></i>
                        <h3 class="text-xl font-medium text-gray-900 mb-2">予約履歴がありません</h3>
                        <p class="text-gray-600 mb-6">まだセミナーやイベントの予約をしていません。<br>興味のあるセミナーを探してみましょう。</p>
                        <a href="{{ route('seminars.index') }}" class="inline-flex items-center px-6 py-3 bg-konkatsu-primary text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>
                            セミナーを探す
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- フッター -->
    <footer class="bg-gray-900 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-graduation-cap mr-2"></i>婚活教習所
                </h3>
                <p class="text-gray-400 mb-6">あなたの理想のパートナーとの出会いをサポートします</p>
                <div class="text-sm text-gray-500">
                    <p>&copy; 2025 婚活教習所. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>