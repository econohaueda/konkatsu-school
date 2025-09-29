@extends('layouts.app')

@section('title', '開催日程 | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">開催日程</h1>
            <p class="text-gray-600">近日開催予定の婚活講座スケジュールです</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <form method="GET" action="{{ route('schedules.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="seminar" class="block text-sm font-medium text-gray-700 mb-2">講座で絞り込み</label>
                    <select name="seminar" id="seminar" class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                        <option value="">全ての講座</option>
                        @foreach($seminars as $seminar)
                            <option value="{{ $seminar->slug }}" {{ request('seminar') == $seminar->slug ? 'selected' : '' }}>
                                {{ $seminar->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="instructor" class="block text-sm font-medium text-gray-700 mb-2">講師で絞り込み</label>
                    <select name="instructor" id="instructor" class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                        <option value="">全ての講師</option>
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}" {{ request('instructor') == $instructor->id ? 'selected' : '' }}>
                                {{ $instructor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">開始日</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full bg-pink-600 text-white px-4 py-2 rounded-md hover:bg-pink-700 transition-colors font-medium">
                        絞り込み
                    </button>
                </div>
            </form>
        </div>

        <!-- Schedules Grid -->
        @if($schedules->isNotEmpty())
            <div class="space-y-6 mb-8">
                @foreach($schedules as $schedule)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-xl font-semibold text-gray-900">
                                        <a href="{{ route('seminars.show', $schedule->seminar) }}" class="hover:text-pink-600 transition-colors">
                                            {{ $schedule->seminar->title }}
                                        </a>
                                    </h3>
                                    <span class="px-3 py-1 bg-{{ $schedule->isFull() ? 'red' : ($schedule->isNearlyFull() ? 'yellow' : 'green') }}-100 text-{{ $schedule->isFull() ? 'red' : ($schedule->isNearlyFull() ? 'yellow' : 'green') }}-800 text-sm font-medium rounded-full">
                                        {{ $schedule->getStatusBadge() }}
                                    </span>
                                </div>

                                <p class="text-gray-600 mb-4 line-clamp-2">
                                    {{ Str::limit($schedule->seminar->description, 150) }}
                                </p>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $schedule->start_datetime->format('Y/m/d (D)') }}
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $schedule->start_datetime->format('H:i') }} - {{ $schedule->end_datetime->format('H:i') }}
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $schedule->venue->name }}
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $schedule->instructor->name }}
                                    </div>
                                </div>
                            </div>

                            <div class="ml-6 text-right">
                                <div class="text-2xl font-bold text-gray-900 mb-2">
                                    @if($schedule->getPrice() > 0)
                                        ¥{{ number_format($schedule->getPrice()) }}
                                    @else
                                        無料
                                    @endif
                                </div>
                                <div class="text-sm text-gray-500 mb-3">
                                    残り {{ $schedule->availableSlots() }} 席
                                </div>
                                @if(!$schedule->isFull() && $schedule->start_datetime > now())
                                    <a href="{{ route('booking.show', $schedule) }}" 
                                       class="inline-block bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 transition-colors font-medium">
                                        予約する
                                    </a>
                                @else
                                    <span class="inline-block bg-gray-400 text-white px-6 py-2 rounded-lg cursor-not-allowed font-medium">
                                        {{ $schedule->isFull() ? '満席' : '開催済み' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($schedule->special_notes)
                            <div class="mt-4 p-3 bg-pink-50 border border-pink-200 rounded-md">
                                <h4 class="font-medium text-pink-800 mb-1">特別なお知らせ</h4>
                                <p class="text-pink-700 text-sm">{{ $schedule->special_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $schedules->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="mb-4">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">開催予定が見つかりません</h3>
                    <p class="text-gray-600 mb-4">
                        @if(request()->hasAny(['seminar', 'instructor', 'date_from', 'date_to']))
                            検索条件を変更してお試しください。
                        @else
                            現在開催予定の講座がありません。
                        @endif
                    </p>
                    @if(request()->hasAny(['seminar', 'instructor', 'date_from', 'date_to']))
                        <a href="{{ route('schedules.index') }}" class="text-pink-600 font-medium hover:text-pink-800">
                            全ての日程を表示
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// フォームの自動送信（セレクトボックス変更時）
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const selects = form.querySelectorAll('select');
    
    selects.forEach(select => {
        select.addEventListener('change', function() {
            form.submit();
        });
    });
});
</script>
@endpush
@endsection