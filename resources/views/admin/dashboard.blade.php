@extends('admin.layouts.app')

@section('title', 'ダッシュボード')

@section('page-title', 'ダッシュボード')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Seminars -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">総講座数</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_seminars'] }}</p>
                <p class="text-xs text-gray-500">アクティブ: {{ $stats['active_seminars'] }}</p>
            </div>
        </div>
    </div>

    <!-- Total Instructors -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 admin-secondary-green rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-users text-green-700 text-xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">講師数</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_instructors'] }}</p>
                <p class="text-xs text-gray-500">アクティブ: {{ $stats['active_instructors'] }}</p>
            </div>
        </div>
    </div>

    <!-- Upcoming Schedules -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-calendar-alt text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">開催予定</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['upcoming_schedules'] }}</p>
                <p class="text-xs text-gray-500">今後の講座</p>
            </div>
        </div>
    </div>

    <!-- Pending Reviews -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fas fa-star text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">承認待ちレビュー</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_reviews'] }}</p>
                <p class="text-xs text-gray-500">総レビュー: {{ $stats['total_reviews'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Reviews -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-star mr-2 text-yellow-500"></i>
                    最新のレビュー
                </h3>
                <a href="{{ route('admin.reviews.index') }}" class="text-sm text-green-600 hover:text-green-700">
                    すべて見る <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="p-6">
                @if($latest_reviews->isNotEmpty())
                    <div class="space-y-4">
                        @foreach($latest_reviews as $review)
                            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-pink-600"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center mb-1">
                                        <p class="font-medium text-gray-900">{{ $review->reviewer_name }}</p>
                                        <div class="ml-2 flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star text-xs {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full {{ $review->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $review->is_approved ? '承認済み' : '承認待ち' }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-1">{{ $review->seminar->title ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-800 line-clamp-2">{{ Str::limit($review->comment, 100) }}</p>
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $review->created_at->diffForHumans() }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-star text-4xl mb-4"></i>
                        <p>レビューがありません</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Upcoming Schedules & Popular Seminars -->
    <div class="space-y-8">
        <!-- Upcoming Schedules -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-calendar-alt mr-2 text-purple-500"></i>
                    開催予定
                </h3>
                <a href="{{ route('admin.schedules.index') }}" class="text-sm text-green-600 hover:text-green-700">
                    すべて見る <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="p-6">
                @if($upcoming_schedules->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($upcoming_schedules as $schedule)
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 text-sm">{{ $schedule->seminar->title }}</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $schedule->instructor->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-green-600 mt-1">
                                        {{ $schedule->start_datetime->format('m/d H:i') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-gray-500">
                        <i class="fas fa-calendar text-3xl mb-2"></i>
                        <p class="text-sm">予定がありません</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Popular Seminars -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-fire mr-2 text-red-500"></i>
                    人気の講座
                </h3>
            </div>
            
            <div class="p-6">
                @if($popular_seminars->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($popular_seminars as $seminar)
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 text-sm">{{ $seminar->title }}</p>
                                    <p class="text-xs text-gray-600 mt-1">
                                        今月 {{ $seminar->schedules_count }} 回開催
                                    </p>
                                </div>
                                <div class="text-green-600">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-gray-500">
                        <i class="fas fa-chart-bar text-3xl mb-2"></i>
                        <p class="text-sm">データがありません</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.seminars.create') }}" 
       class="admin-primary-green text-white p-4 rounded-lg text-center hover:shadow-md transition-all">
        <i class="fas fa-plus mb-2 text-xl"></i>
        <p class="font-medium">新しい講座を作成</p>
    </a>
    
    <a href="{{ route('admin.schedules.create') }}" 
       class="bg-purple-600 text-white p-4 rounded-lg text-center hover:bg-purple-700 hover:shadow-md transition-all">
        <i class="fas fa-calendar-plus mb-2 text-xl"></i>
        <p class="font-medium">スケジュール追加</p>
    </a>
    
    <a href="{{ route('admin.instructors.create') }}" 
       class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700 hover:shadow-md transition-all">
        <i class="fas fa-user-plus mb-2 text-xl"></i>
        <p class="font-medium">講師を追加</p>
    </a>
    
    <a href="{{ route('admin.reviews.index') }}?filter=pending" 
       class="bg-yellow-600 text-white p-4 rounded-lg text-center hover:bg-yellow-700 hover:shadow-md transition-all">
        <i class="fas fa-check mb-2 text-xl"></i>
        <p class="font-medium">レビュー承認</p>
    </a>
</div>

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush
@endsection