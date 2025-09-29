@extends('layouts.mypage')

@section('title', 'マイページ')
@section('page-title', 'マイページ')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .material-card {
        transition: box-shadow 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .material-card:hover {
        box-shadow: 0 14px 28px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.08);
    }
</style>
@endpush

@section('content')
    <!-- ウェルカムセクション -->
    <div class="bg-konkatsu-surface rounded-xl shadow-sm p-8 mb-8 material-card">
        <div class="text-center">
            <div class="w-24 h-24 bg-gradient-to-r from-konkatsu-primary to-konkatsu-secondary rounded-full mx-auto mb-6 flex items-center justify-center">
                <i class="fas fa-user text-3xl text-konkatsu-on-primary"></i>
            </div>
            <h1 class="text-3xl font-bold text-konkatsu-on-surface mb-2">おかえりなさい、{{ $user->name }}さん</h1>
            <p class="text-konkatsu-on-surface-variant text-lg">今日も素敵な一歩を踏み出しましょう</p>
        </div>
    </div>

    <!-- ダッシュボードグリッド -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- スコア概要カード -->
        <div class="lg:col-span-2">
            <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-konkatsu-on-surface flex items-center">
                        <i class="fas fa-chart-radar text-konkatsu-primary mr-3"></i>
                        あなたのスコア
                    </h2>
                    <a href="{{ route('mypage.scores') }}" class="text-konkatsu-primary hover:text-konkatsu-secondary text-sm font-medium transition-colors">
                        詳細を見る <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="relative h-64">
                    <canvas id="scoreRadarChart"></canvas>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-sm text-konkatsu-on-surface-variant">総合スコア</p>
                    <p class="text-2xl font-bold text-konkatsu-primary">
                        {{ number_format(($scores['communication'] + $scores['grooming'] + $scores['manner'] + $scores['conversation'] + $scores['consideration'] + $scores['proactivity']) / 6, 1) }}
                        <span class="text-sm font-normal text-konkatsu-on-surface-variant">/ 100</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- クイックアクション -->
        <div class="space-y-6">
            <!-- 次回予約カード -->
            <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card">
                <h3 class="text-lg font-semibold text-konkatsu-on-surface mb-4 flex items-center">
                    <i class="fas fa-calendar-plus text-konkatsu-accent mr-3"></i>
                    次回予約
                </h3>
                @if($nextBooking)
                    <div class="space-y-2">
                        <p class="text-konkatsu-on-surface font-medium">{{ $nextBooking->seminar->title }}</p>
                        <p class="text-konkatsu-on-surface-variant text-sm">
                            <i class="fas fa-clock mr-1"></i>
                            {{ $nextBooking->schedule->start_time->format('Y/m/d H:i') }}
                        </p>
                        <p class="text-konkatsu-on-surface-variant text-sm">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            {{ $nextBooking->schedule->venue->name }}
                        </p>
                    </div>
                @else
                    <p class="text-konkatsu-on-surface-variant text-sm mb-4">予約がありません</p>
                    <a href="#" class="inline-flex items-center px-4 py-2 bg-konkatsu-primary text-konkatsu-on-primary text-sm font-medium rounded-lg hover:bg-konkatsu-primary-variant transition-colors">
                        <i class="fas fa-plus mr-2"></i>
                        新しい予約
                    </a>
                @endif
            </div>

            <!-- 最新レビュー -->
            <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card">
                <h3 class="text-lg font-semibold text-konkatsu-on-surface mb-4 flex items-center">
                    <i class="fas fa-star text-konkatsu-warm mr-3"></i>
                    最新フィードバック
                </h3>
                @if($latestReview)
                    <div class="space-y-3">
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-{{ $i <= $latestReview->rating ? 'konkatsu-warm' : 'gray-300' }} text-sm"></i>
                            @endfor
                            <span class="text-konkatsu-on-surface-variant text-sm ml-2">{{ $latestReview->rating }}/5</span>
                        </div>
                        <p class="text-konkatsu-on-surface text-sm">{{ Str::limit($latestReview->comment, 100) }}</p>
                        <p class="text-konkatsu-on-surface-variant text-xs">
                            {{ $latestReview->created_at->format('Y/m/d') }}
                        </p>
                    </div>
                @else
                    <p class="text-konkatsu-on-surface-variant text-sm">まだレビューがありません</p>
                @endif
            </div>
        </div>
    </div>

    <!-- 統計カード -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card text-center">
            <div class="w-12 h-12 bg-konkatsu-primary bg-opacity-10 rounded-lg mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-graduation-cap text-konkatsu-primary text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-konkatsu-on-surface mb-1">{{ $totalSeminars }}</p>
            <p class="text-konkatsu-on-surface-variant text-sm">受講セミナー数</p>
        </div>

        <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card text-center">
            <div class="w-12 h-12 bg-konkatsu-accent bg-opacity-10 rounded-lg mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-trophy text-konkatsu-accent text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-konkatsu-on-surface mb-1">{{ $achievements }}</p>
            <p class="text-konkatsu-on-surface-variant text-sm">達成バッジ</p>
        </div>

        <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card text-center">
            <div class="w-12 h-12 bg-konkatsu-secondary bg-opacity-10 rounded-lg mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-heart text-konkatsu-secondary text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-konkatsu-on-surface mb-1">{{ $favoriteCount }}</p>
            <p class="text-konkatsu-on-surface-variant text-sm">お気に入り講師</p>
        </div>

        <div class="bg-konkatsu-surface rounded-xl shadow-sm p-6 material-card text-center">
            <div class="w-12 h-12 bg-konkatsu-warm bg-opacity-10 rounded-lg mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-calendar-check text-konkatsu-warm text-xl"></i>
            </div>
            <p class="text-2xl font-bold text-konkatsu-on-surface mb-1">{{ $attendanceRate }}%</p>
            <p class="text-konkatsu-on-surface-variant text-sm">出席率</p>
        </div>
    </div>

    <!-- アクションボタン -->
    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('evaluation.start') }}" class="flex-1 bg-gradient-to-r from-konkatsu-primary to-konkatsu-secondary text-konkatsu-on-primary px-6 py-4 rounded-xl font-medium text-center hover:shadow-lg transition-all duration-300 flex items-center justify-center">
            <i class="fas fa-clipboard-check mr-3"></i>
            自己診断テストを受ける
        </a>
        <a href="{{ route('mypage.bookings') }}" class="flex-1 bg-konkatsu-surface border border-konkatsu-primary text-konkatsu-primary px-6 py-4 rounded-xl font-medium text-center hover:bg-konkatsu-primary hover:text-konkatsu-on-primary transition-all duration-300 flex items-center justify-center">
            <i class="fas fa-history mr-3"></i>
            予約履歴を確認
        </a>
    </div>

@push('scripts')
<script>
    // Chart.js レーダーチャート
    const ctx = document.getElementById('scoreRadarChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['コミュニケーション', '身だしなみ', 'マナー', '会話力', '気配り', '積極性'],
            datasets: [{
                label: '現在のスコア',
                data: [{{ $scores['communication'] ?? 0 }}, {{ $scores['grooming'] ?? 0 }}, {{ $scores['manner'] ?? 0 }}, {{ $scores['conversation'] ?? 0 }}, {{ $scores['consideration'] ?? 0 }}, {{ $scores['proactivity'] ?? 0 }}],
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderColor: 'rgb(99, 102, 241)',
                borderWidth: 2,
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgb(99, 102, 241)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                r: {
                    beginAtZero: true,
                    max: 100,
                    min: 0,
                    ticks: {
                        stepSize: 20,
                        color: '#6b7280'
                    },
                    grid: {
                        color: '#e5e7eb'
                    },
                    pointLabels: {
                        color: '#374151',
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection