<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>マイページ - 婚活教習所</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js for Radar Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'japanese': ['Noto Sans JP', 'Roboto', 'sans-serif']
                    },
                    colors: {
                        'konkatsu': {
                            'primary': '#3B82F6', // blue-500
                            'secondary': '#EC4899', // pink-500
                            'accent': '#10B981', // green-500
                            'warm': '#F59E0B', // amber-500
                            'surface': '#FFFFFF',
                            'background': '#F8FAFC', // slate-50
                            'on-primary': '#FFFFFF',
                            'on-surface': '#1E293B', // slate-800
                            'on-surface-variant': '#64748B', // slate-500
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .material-card {
            transition: box-shadow 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .material-card:hover {
            box-shadow: 0 14px 28px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.08);
        }
    </style>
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
                <a href="{{ route('mypage') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-konkatsu-primary text-sm font-medium text-konkatsu-primary">
                    <i class="fas fa-home mr-2"></i>概要
                </a>
                <a href="{{ route('mypage.scores') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-chart-line mr-2"></i>スコア履歴
                </a>
                <a href="{{ route('mypage.bookings') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-calendar-check mr-2"></i>予約履歴
                </a>
                <a href="{{ route('mypage.reports') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-file-alt mr-2"></i>レポート
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-konkatsu-on-surface">マイページ</h1>
            <p class="text-konkatsu-on-surface-variant mt-1">ようこそ、{{ $user->name }}さん！あなたの婚活状況を確認しましょう。</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Score Radar Chart -->
                <div class="bg-konkatsu-surface rounded-xl shadow-md material-card p-6">
                    <h2 class="text-xl font-semibold text-konkatsu-on-surface mb-4">現在の婚活力スコア</h2>
                    <div class="max-w-md mx-auto">
                        <canvas id="scoreRadarChart"></canvas>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="bg-konkatsu-surface rounded-xl shadow-md material-card">
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-konkatsu-on-surface">最近の予約</h2>
                        <a href="{{ route('mypage.bookings') }}" class="text-sm font-medium text-konkatsu-primary hover:underline">
                            すべて表示 <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    @if($recentBookings->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach($recentBookings as $booking)
                                <li class="p-6 hover:bg-gray-50 transition-colors">
                                    <div class="flex flex-col sm:flex-row justify-between items-start">
                                        <div class="mb-2 sm:mb-0">
                                            <h3 class="font-semibold text-konkatsu-on-surface">{{ $booking->seminar->title }}</h3>
                                            <p class="text-sm text-konkatsu-on-surface-variant mt-1">
                                                <i class="far fa-calendar-alt mr-2"></i>{{ $booking->schedule->start_datetime->format('Y年m月d日 H:i') }}
                                            </p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                                @if($booking->status === 'confirmed') bg-blue-100 text-blue-800
                                                @elseif($booking->status === 'completed') bg-green-100 text-green-800
                                                @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800
                                                @endif">
                                                @if($booking->status === 'confirmed') 予約済み
                                                @elseif($booking->status === 'completed') 受講済み
                                                @elseif($booking->status === 'cancelled') キャンセル
                                                @else {{ $booking->status }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="p-12 text-center">
                            <i class="fas fa-calendar-plus text-4xl text-gray-300 mb-4"></i>
                            <p class="text-konkatsu-on-surface-variant">最近の予約はありません。</p>
                            <a href="{{ route('seminars.index') }}" class="mt-4 inline-block bg-konkatsu-primary text-konkatsu-on-primary px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-600 transition-colors">
                                セミナーを探す
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-8">
                <!-- Stats Cards -->
                <div class="bg-konkatsu-surface rounded-xl shadow-md material-card p-6">
                    <h3 class="text-lg font-semibold text-konkatsu-on-surface mb-4">サマリー</h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-chart-line text-xl text-konkatsu-primary"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-konkatsu-on-surface-variant">現在の総合スコア</p>
                                <p class="text-2xl font-bold text-konkatsu-on-surface">{{ $totalScore }}</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center">
                                <i class="fas fa-book-open text-xl text-konkatsu-secondary"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-konkatsu-on-surface-variant">受講済み講座</p>
                                <p class="text-2xl font-bold text-konkatsu-on-surface">{{ $completedBookings }}</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-xl text-konkatsu-warm"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-konkatsu-on-surface-variant">予約中の講座</p>
                                <p class="text-2xl font-bold text-konkatsu-on-surface">{{ $totalBookings - $completedBookings }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="bg-konkatsu-surface rounded-xl shadow-md material-card p-6 text-center">
                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto">
                        <i class="fas fa-rocket text-3xl text-konkatsu-accent"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-konkatsu-on-surface mt-4">次のステップへ</h3>
                    <p class="text-sm text-konkatsu-on-surface-variant mt-2 mb-4">新しい評価テストで<br>あなたの成長を測定しましょう。</p>
                    <a href="{{ route('evaluation.start') }}" class="w-full bg-konkatsu-accent text-white px-4 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium">
                        <i class="fas fa-redo mr-2"></i>
                        評価テストを受ける
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('scoreRadarChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'radar',
                    data: {
                        labels: ['コミュニケーション力', '第一印象・魅力度', '自己認識・マインド', '社交性・人間関係'],
                        datasets: [{
                            label: '婚活力スコア',
                            data: [
                                {{ $scores['communication'] }},
                                {{ $scores['attraction'] }},
                                {{ $scores['mindset'] }},
                                {{ $scores['social'] }}
                            ],
                            backgroundColor: 'rgba(59, 130, 246, 0.2)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 2,
                            pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: 'rgba(59, 130, 246, 1)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        scales: {
                            r: {
                                angleLines: {
                                    color: '#E5E7EB' // gray-200
                                },
                                grid: {
                                    color: '#E5E7EB' // gray-200
                                },
                                pointLabels: {
                                    font: {
                                        size: 14,
                                        family: "'Noto Sans JP', 'Roboto', sans-serif"
                                    },
                                    color: '#475569' // slate-600
                                },
                                ticks: {
                                    backdropColor: 'rgba(255, 255, 255, 0.75)',
                                    color: '#64748B', // slate-500
                                    stepSize: 20
                                },
                                suggestedMin: 0,
                                suggestedMax: 100
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>