<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>評価テスト - 婚活教習所</title>
    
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

<body class="font-japanese bg-gray-50 min-h-screen">
    <!-- ヘッダー -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-konkatsu-primary">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        婚活教習所
                    </a>
                    <span class="text-gray-500">|</span>
                    <span class="text-lg text-gray-700">評価テスト</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('mypage') }}" class="text-gray-600 hover:text-konkatsu-primary transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i>マイページに戻る
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- ページタイトル -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">婚活スキル評価テスト</h1>
                <p class="text-xl text-gray-600 mb-6">あなたの現在の婚活スキルレベルを測定します</p>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-konkatsu-primary text-xl mt-1 mr-3"></i>
                        <div class="text-left">
                            <h3 class="font-semibold text-gray-900 mb-2">テストについて</h3>
                            <ul class="text-sm text-gray-700 space-y-1">
                                <li>• 全20問の質問にお答えください（約10分）</li>
                                <li>• 4つのカテゴリー（コミュニケーション、魅力度、マインドセット、社交性）で評価します</li>
                                <li>• 正直にお答えいただくことで、より正確な評価結果を得られます</li>
                                <li>• 結果は即座に表示され、改善点とおすすめセミナーをご提案します</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 評価テストフォーム -->
            <form action="{{ route('evaluation.submit') }}" method="POST" id="evaluationForm">
                @csrf
                
                @php $questionIndex = 0; @endphp
                @foreach($questions as $category => $categoryQuestions)
                <!-- カテゴリーセクション -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-2xl font-semibold text-gray-900">
                            <i class="mr-3
                                @if($category === 'communication') fas fa-comments text-blue-500
                                @elseif($category === 'attraction') fas fa-star text-pink-500
                                @elseif($category === 'mindset') fas fa-brain text-purple-500
                                @elseif($category === 'social') fas fa-users text-green-500
                                @endif"></i>
                            @if($category === 'communication') コミュニケーション力
                            @elseif($category === 'attraction') 第一印象・魅力度
                            @elseif($category === 'mindset') 自己認識・マインド
                            @elseif($category === 'social') 社交性・人間関係
                            @endif
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        @foreach($categoryQuestions as $question)
                        @php $questionIndex++; @endphp
                        <div class="mb-8 last:mb-0">
                            <div class="flex items-start mb-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 bg-konkatsu-primary text-white text-sm font-medium rounded-full mr-3 mt-1 flex-shrink-0">
                                    {{ $questionIndex }}
                                </span>
                                <h3 class="text-lg font-medium text-gray-900 leading-relaxed">{{ $question }}</h3>
                            </div>
                            
                            <div class="ml-11">
                                <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
                                    @for($i = 1; $i <= 5; $i++)
                                    <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                                        <input type="radio" name="answers[{{ $questionIndex - 1 }}]" value="{{ $i }}" class="sr-only peer" required>
                                        <div class="flex flex-col items-center w-full peer-checked:bg-konkatsu-primary peer-checked:text-white peer-checked:border-konkatsu-primary rounded-md p-2 transition-colors">
                                            <span class="text-sm font-medium">{{ $i }}</span>
                                            <span class="text-xs mt-1">
                                                @if($i === 1) 全くない
                                                @elseif($i === 2) あまりない
                                                @elseif($i === 3) 普通
                                                @elseif($i === 4) まあまあ
                                                @elseif($i === 5) とても
                                                @endif
                                            </span>
                                        </div>
                                    </label>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <!-- 送信ボタン -->
                <div class="text-center py-8">
                    <button type="submit" class="inline-flex items-center px-8 py-4 bg-konkatsu-primary text-white text-lg font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        <i class="fas fa-chart-line mr-3"></i>
                        評価結果を見る
                    </button>
                </div>
            </form>

            <!-- 進捗インジケーター -->
            <div class="fixed bottom-6 right-6 bg-white rounded-full shadow-lg p-4 border border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 relative">
                        <svg class="w-12 h-12 transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-gray-200" stroke="currentColor" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                            <path id="progress-circle" class="text-konkatsu-primary transition-all duration-300" stroke="currentColor" stroke-width="3" stroke-linecap="round" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" stroke-dasharray="0, 100"></path>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span id="progress-text" class="text-xs font-medium text-gray-700">0%</span>
                        </div>
                    </div>
                    <div class="text-sm">
                        <div class="font-medium text-gray-900">進捗</div>
                        <div class="text-gray-600"><span id="answered-count">0</span>/20</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 進捗追跡
        function updateProgress() {
            const totalQuestions = 20;
            const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
            const progress = Math.round((answeredQuestions / totalQuestions) * 100);
            
            document.getElementById('progress-text').textContent = progress + '%';
            document.getElementById('answered-count').textContent = answeredQuestions;
            
            const circle = document.getElementById('progress-circle');
            const circumference = 100; // SVGの円周
            const offset = circumference - (progress / 100) * circumference;
            circle.style.strokeDasharray = `${circumference - offset}, ${circumference}`;
        }

        // ラジオボタンの変更を監視
        document.addEventListener('change', function(e) {
            if (e.target.type === 'radio') {
                updateProgress();
            }
        });

        // フォーム送信前のバリデーション
        document.getElementById('evaluationForm').addEventListener('submit', function(e) {
            const totalQuestions = 20;
            const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
            
            if (answeredQuestions < totalQuestions) {
                e.preventDefault();
                alert(`すべての質問にお答えください。\n回答済み: ${answeredQuestions}/${totalQuestions}`);
                return;
            }
            
            // 送信中の表示
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>結果を計算中...';
        });

        // 初期進捗表示
        updateProgress();
    </script>

    <style>
        /* ラジオボタンのカスタムスタイル */
        input[type="radio"]:checked + div {
            background-color: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        
        /* スムーズなアニメーション */
        .transition-colors {
            transition: all 0.2s ease-in-out;
        }
    </style>
</body>
</html>