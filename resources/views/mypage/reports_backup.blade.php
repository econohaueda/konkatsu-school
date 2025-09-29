<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>成長レポート - 婚活教習所</title>
    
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
                    <span class="text-lg text-konkatsu-on-surface-variant hidden sm:block">成長レポート</span>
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
                <a href="{{ route('mypage.bookings') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-konkatsu-on-surface-variant hover:text-konkatsu-primary hover:border-gray-300 transition-colors">
                    <i class="fas fa-calendar-check mr-2"></i>予約履歴
                </a>
                <a href="{{ route('mypage.reports') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-konkatsu-primary text-sm font-medium text-konkatsu-primary">
                    <i class="fas fa-file-alt mr-2"></i>レポート
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- ページタイトル -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">成長レポート</h1>
                <p class="text-gray-600">あなたの婚活スキルの成長状況と詳細な分析結果です。</p>
            </div>

            <!-- 総合評価 -->
            <div class="bg-gradient-to-r from-konkatsu-primary to-blue-600 rounded-lg text-white p-8 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-5xl font-bold mb-2">{{ $reportData['total_score'] }}</div>
                        <div class="text-xl opacity-90">総合スコア</div>
                        <div class="text-sm opacity-75 mt-1">{{ $reportData['evaluation_date'] }} 更新</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-2">{{ $reportData['completed_courses'] }}回</div>
                        <div class="text-lg opacity-90">受講完了</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-2">+{{ $reportData['growth_rate'] }}%</div>
                        <div class="text-lg opacity-90">成長率</div>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <div class="text-xl font-medium">{{ $reportData['level'] }}</div>
                </div>
            </div>

            <!-- 詳細スコア -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">
                    <i class="fas fa-chart-bar text-konkatsu-primary mr-2"></i>詳細スコア
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($reportData['scores'] as $category => $score)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-medium text-gray-900">
                                @if($category === 'communication') コミュニケーション力
                                @elseif($category === 'attraction') 第一印象・魅力度
                                @elseif($category === 'mindset') 自己認識・マインド
                                @elseif($category === 'social') 社交性・人間関係
                                @endif
                            </span>
                            <span class="text-lg font-bold text-konkatsu-primary">{{ $score }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-konkatsu-primary to-blue-500 h-2 rounded-full transition-all duration-300" style="width: {{ $score }}%"></div>
                        </div>
                        <div class="mt-2 text-xs text-gray-600 flex justify-between">
                            <span>0</span>
                            <span>50</span>
                            <span>100</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- 強み -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-star text-konkatsu-warm mr-2"></i>あなたの強み
                    </h2>
                    <div class="space-y-3">
                        @foreach($reportData['feedback']['strengths'] as $strength)
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex-shrink-0">
                                <div class="w-2 h-2 bg-konkatsu-accent rounded-full"></div>
                            </div>
                            <div class="ml-3 text-gray-700">{{ $strength }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 改善点 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                        <i class="fas fa-arrow-up text-konkatsu-secondary mr-2"></i>改善ポイント
                    </h2>
                    <div class="space-y-3">
                        @foreach($reportData['feedback']['improvements'] as $improvement)
                        <div class="flex items-center p-3 bg-red-50 rounded-lg">
                            <div class="flex-shrink-0">
                                <div class="w-2 h-2 bg-konkatsu-secondary rounded-full"></div>
                            </div>
                            <div class="ml-3 text-gray-700">{{ $improvement }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- おすすめアクション -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">
                    <i class="fas fa-lightbulb text-konkatsu-warm mr-2"></i>おすすめアクション
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($reportData['feedback']['recommendations'] as $recommendation)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-konkatsu-primary mt-1"></i>
                            </div>
                            <div class="ml-3 text-gray-700">{{ $recommendation }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- アクションボタン -->
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('seminars.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-konkatsu-primary text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    おすすめセミナーを探す
                </a>
                <a href="{{ route('evaluation.start') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white text-konkatsu-primary border border-konkatsu-primary font-medium rounded-lg hover:bg-blue-50 transition-colors">
                    <i class="fas fa-redo mr-2"></i>
                    再評価テストを受ける
                </a>
                <button onclick="window.print()" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                    <i class="fas fa-print mr-2"></i>
                    レポートを印刷
                </button>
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

    <style>
        @media print {
            header, nav, footer, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .container {
                max-width: none !important;
                padding: 0 !important;
            }
        }
    </style>
</body>
</html>