<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>スコア履歴 - 婚活教習所</title>
    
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
                    <span class="text-lg text-konkatsu-on-surface-variant hidden sm:block">スコア履歴</span>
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
                <a href="{{ route('mypage.scores') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-konkatsu-primary text-sm font-medium text-konkatsu-primary">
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

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- ページタイトル -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">スコア履歴</h1>
                <p class="text-gray-600">評価テストの結果とスコアの推移を確認できます。</p>
            </div>

            <!-- 最新スコア -->
            @if($evaluationHistory->isNotEmpty())
            @php $latestEvaluation = $evaluationHistory->first() @endphp
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">
                    <i class="fas fa-trophy text-konkatsu-warm mr-2"></i>最新スコア
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-konkatsu-primary mb-1">{{ $latestEvaluation['total_score'] }}</div>
                        <div class="text-sm text-gray-600">総合スコア</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-konkatsu-secondary mb-1">{{ $latestEvaluation['communication'] }}</div>
                        <div class="text-sm text-gray-600">コミュニケーション</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-konkatsu-secondary mb-1">{{ $latestEvaluation['attraction'] }}</div>
                        <div class="text-sm text-gray-600">魅力度</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-konkatsu-secondary mb-1">{{ $latestEvaluation['mindset'] }}</div>
                        <div class="text-sm text-gray-600">マインドセット</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-konkatsu-secondary mb-1">{{ $latestEvaluation['social'] }}</div>
                        <div class="text-sm text-gray-600">社交性</div>
                    </div>
                </div>
            </div>
            @endif

            <!-- スコア履歴テーブル -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">
                        <i class="fas fa-history text-konkatsu-primary mr-2"></i>スコア履歴
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">日付</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">総合スコア</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">コミュニケーション</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">魅力度</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">マインドセット</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">社交性</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($evaluationHistory as $evaluation)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($evaluation['date'])->format('Y年m月d日') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if($evaluation['total_score'] >= 70) bg-green-100 text-green-800
                                        @elseif($evaluation['total_score'] >= 60) bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ $evaluation['total_score'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-sm text-gray-900">{{ $evaluation['communication'] }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-sm text-gray-900">{{ $evaluation['attraction'] }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-sm text-gray-900">{{ $evaluation['mindset'] }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="text-sm text-gray-900">{{ $evaluation['social'] }}</div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-chart-line text-4xl mb-4 opacity-50"></i>
                                        <p class="text-lg mb-2">まだ評価テストを受けていません</p>
                                        <p class="text-sm">評価テストを受けて、あなたの婚活スキルを測定しましょう。</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- アクションボタン -->
            <div class="mt-8 text-center">
                <a href="{{ route('evaluation.start') }}" class="inline-flex items-center px-6 py-3 bg-konkatsu-primary text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-clipboard-check mr-2"></i>
                    新しい評価テストを受ける
                </a>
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