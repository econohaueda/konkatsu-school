@extends('layouts.base')

@section('title', '講座・イベント一覧 | 婚活教習所')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .filter-btn.active {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        color: white;
        transform: scale(1.05);
    }
</style>
@endpush

@section('content')
    <!-- パンくずリスト -->
    <nav class="bg-white py-3 border-b">
        <div class="container mx-auto px-4">
            <div class="flex items-center space-x-2 text-sm">
                <a href="/" class="text-blue-600 hover:text-blue-800">ホーム</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-600">講座・イベント</span>
            </div>
        </div>
    </nav>

    <!-- ヒーローセクション -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 py-16 text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">講座・イベント一覧</h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto">
                結婚相談所入会前に必要なスキルを身につける各種講座・イベントをご用意しています
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <div class="bg-white bg-opacity-20 px-4 py-2 rounded-full">
                    <i class="fas fa-users mr-2"></i>グループ講座
                </div>
                <div class="bg-white bg-opacity-20 px-4 py-2 rounded-full">
                    <i class="fas fa-user mr-2"></i>個別指導
                </div>
                <div class="bg-white bg-opacity-20 px-4 py-2 rounded-full">
                    <i class="fas fa-calendar-alt mr-2"></i>イベント
                </div>
            </div>
        </div>
    </section>

    <!-- メインコンテンツ -->
    <main class="py-8 bg-gray-50">
        <div class="container mx-auto px-4">
            <!-- フィルター -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-filter text-konkatsu-primary"></i>
                        <span class="font-semibold text-gray-800">フィルター:</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button class="px-4 py-2 bg-konkatsu-primary text-white rounded-lg hover:bg-konkatsu-accent transition-colors filter-btn active" data-filter="all">
                            すべて
                        </button>
                        <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-konkatsu-light transition-colors filter-btn" data-filter="beginner">
                            初級
                        </button>
                        <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-konkatsu-light transition-colors filter-btn" data-filter="intermediate">
                            中級
                        </button>
                        <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-konkatsu-light transition-colors filter-btn" data-filter="advanced">
                            上級
                        </button>
                        <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-konkatsu-light transition-colors filter-btn" data-filter="practical">
                            実践
                        </button>
                    </div>
                </div>
            </div>

            <!-- セミナーグリッド -->
            @if($seminars->count() > 0)
                <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8 mb-8">
                    @foreach($seminars as $seminar)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow seminar-card" data-difficulty="{{ $seminar->difficulty_level }}">
                        <div class="relative h-48 bg-gradient-to-br from-konkatsu-primary to-konkatsu-secondary">
                            @if($seminar->image_url)
                                <img src="{{ asset('storage/' . $seminar->image_url) }}" alt="{{ $seminar->title }}画像" class="absolute inset-0 w-full h-full object-cover">
                            @else
                                <div class="absolute inset-0 bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-4xl text-gray-400"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                @switch($seminar->difficulty_level)
                                    @case('beginner')
                                        <span class="bg-white bg-opacity-90 text-konkatsu-primary px-3 py-1 rounded-full text-sm font-medium">初級</span>
                                        @break
                                    @case('intermediate')
                                        <span class="bg-white bg-opacity-90 text-konkatsu-secondary px-3 py-1 rounded-full text-sm font-medium">中級</span>
                                        @break
                                    @case('advanced')
                                        <span class="bg-white bg-opacity-90 text-konkatsu-accent px-3 py-1 rounded-full text-sm font-medium">上級</span>
                                        @break
                                    @default
                                        <span class="bg-white bg-opacity-90 text-konkatsu-accent px-3 py-1 rounded-full text-sm font-medium">実践</span>
                                @endswitch
                            </div>
                            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ $seminar->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $seminar->short_description }}</p>
                            
                            <div class="space-y-2 mb-4 text-sm">
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-clock mr-2 text-konkatsu-primary"></i>
                                    <span>{{ $seminar->duration }}分</span>
                                </div>
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-users mr-2 text-konkatsu-primary"></i>
                                    <span>定員{{ $seminar->capacity }}名</span>
                                </div>
                                @if($seminar->upcomingSchedules->count() > 0)
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-calendar-alt mr-2 text-konkatsu-primary"></i>
                                    <span>次回: {{ $seminar->upcomingSchedules->first()->start_datetime->format('n/j H:i') }}</span>
                                </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-2xl font-bold text-konkatsu-primary">
                                    ¥{{ number_format($seminar->price) }}
                                </div>
                                <a href="{{ route('seminars.show', $seminar) }}" class="bg-konkatsu-primary text-white px-6 py-2 rounded-lg hover:bg-konkatsu-accent transition-colors">
                                    詳細を見る
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- ページネーション -->
                <div class="flex justify-center">
                    {{ $seminars->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <i class="fas fa-calendar-times text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-600 mb-4">講座・イベントが見つかりません</h3>
                    <p class="text-gray-500 mb-8">現在開催予定の講座・イベントはありません。</p>
                    <a href="/" class="bg-konkatsu-primary text-white px-8 py-3 rounded-lg hover:bg-konkatsu-accent transition-colors">
                        ホームに戻る
                    </a>
                </div>
            @endif
        </div>
    </main>

    <!-- CTAセクション -->
    <section class="bg-gradient-to-r from-konkatsu-primary to-konkatsu-secondary py-16 text-white mt-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">まずは無料診断から始めませんか？</h2>
            <p class="text-lg mb-8 max-w-2xl mx-auto">
                現在の婚活力を診断し、あなたに最適な講座をご提案します
            </p>
            @auth
                <a href="{{ route('evaluation.start') }}" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-konkatsu-light transition-colors">
                    <i class="fas fa-clipboard-check mr-2"></i>無料診断を開始
                </a>
            @else
                <div class="flex flex-col md:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-konkatsu-light transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>会員登録
                    </a>
                    <a href="{{ route('login') }}" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-konkatsu-primary transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>ログイン
                    </a>
                </div>
            @endauth
        </div>
    </section>

@push('scripts')
<script>
        // フィルター機能
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const seminarCards = document.querySelectorAll('.seminar-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');

                    // ボタンのアクティブ状態を更新
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-konkatsu-primary', 'text-white');
                        btn.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    this.classList.add('active', 'bg-konkatsu-primary', 'text-white');
                    this.classList.remove('bg-gray-100', 'text-gray-700');

                    // カードの表示/非表示を切り替え
                    seminarCards.forEach(card => {
                        if (filter === 'all' || card.getAttribute('data-difficulty') === filter) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });

        // スムーススクロール
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // フィルタリング機能
        function filterSeminars(difficulty) {
            const cards = document.querySelectorAll('.seminar-card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if (difficulty === 'all' || card.dataset.difficulty === difficulty) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
@endpush

@endsection