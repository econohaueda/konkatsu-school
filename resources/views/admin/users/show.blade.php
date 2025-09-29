@extends('admin.layouts.app')

@section('title', '会員詳細: ' . $user->name)

@section('content')
<div class="space-y-6">
    <!-- パンくずリスト -->
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.users.index') }}" class="text-gray-700 hover:text-blue-600">
                    <i class="fas fa-users mr-2"></i>会員一覧
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-gray-500">{{ $user->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 基本情報 -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    <div class="w-24 h-24 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $user->name }}</h2>
                    <p class="text-gray-600 mb-4">{{ $user->email }}</p>
                    
                    <div class="space-y-2 mb-6">
                        @if($user->isActive())
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-circle mr-2 text-xs"></i>アクティブ
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-circle mr-2 text-xs"></i>非アクティブ
                            </span>
                        @endif
                        
                        @if($user->is_admin)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-crown mr-2 text-xs"></i>管理者
                            </span>
                        @endif
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">登録日:</span>
                            <span class="font-medium">{{ $user->created_at->format('Y/m/d') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">最終ログイン:</span>
                            <span class="font-medium">{{ $user->last_login_at ? $user->last_login_at->format('Y/m/d H:i') : 'なし' }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex space-x-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-center hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>編集
                    </a>
                    <a href="{{ route('admin.users.scores', $user) }}" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md text-center hover:bg-green-700 transition-colors">
                        <i class="fas fa-chart-line mr-2"></i>スコア管理
                    </a>
                </div>
            </div>
        </div>

        <!-- 統計情報 -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 統計カード -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-500">総予約数</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-500">完了数</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_bookings'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-star text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-500">レビュー数</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_reviews'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-500">平均評価</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['average_rating'], 1) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- スコア推移チャート -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">スコア推移</h3>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                    @foreach(['communication' => 'コミュニケーション', 'grooming' => '身だしなみ', 'manner' => 'マナー', 'conversation' => '会話力', 'consideration' => '気配り', 'proactivity' => '積極性'] as $key => $label)
                        <div class="text-center">
                            <div class="text-sm text-gray-500 mb-1">{{ $label }}</div>
                            <div class="text-2xl font-bold text-blue-600">{{ $scoreHistory->last()[$key] ?? 0 }}</div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $scoreHistory->last()[$key] ?? 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 最近の予約 -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">最近の予約</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($user->bookings->take(5) as $booking)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $booking->seminar->title }}</h4>
                                <p class="text-sm text-gray-500">
                                    {{ $booking->schedule->start_time->format('Y/m/d H:i') }} - 
                                    {{ $booking->schedule->venue->name }}
                                </p>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($booking->status === 'completed') bg-green-100 text-green-800
                                    @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $booking->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-4 text-center text-gray-500">
                        予約履歴がありません。
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection