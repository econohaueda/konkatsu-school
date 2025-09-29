@extends('admin.layouts.app')

@section('title', 'スケジュール詳細')

@section('content')
<div class="container mx-auto max-w-4xl py-8">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- ヘッダー -->
        <div class="bg-konkatsu-primary text-white px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">スケジュール詳細</h1>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.schedules.edit', $schedule) }}" 
                       class="bg-white text-konkatsu-primary px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100">
                        <i class="fas fa-edit mr-1"></i>
                        編集
                    </a>
                    <a href="{{ route('admin.schedules.index') }}" 
                       class="bg-konkatsu-accent text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-700">
                        <i class="fas fa-arrow-left mr-1"></i>
                        一覧に戻る
                    </a>
                </div>
            </div>
        </div>

        <div class="p-6">
            <!-- 基本情報 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="space-y-4">
                    <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">基本情報</h2>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600">講座名</label>
                        <p class="text-lg font-semibold text-gray-800">{{ $schedule->seminar->title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">講師</label>
                        <p class="text-lg text-gray-800">{{ $schedule->instructor->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">会場</label>
                        <p class="text-lg text-gray-800">{{ $schedule->venue->name }}</p>
                        @if($schedule->venue->address)
                            <p class="text-sm text-gray-600">{{ $schedule->venue->address }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">ステータス</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($schedule->status == 'scheduled') bg-green-100 text-green-800
                            @elseif($schedule->status == 'cancelled') bg-red-100 text-red-800
                            @elseif($schedule->status == 'completed') bg-blue-100 text-blue-800
                            @endif">
                            @if($schedule->status == 'scheduled')
                                <i class="fas fa-calendar-check mr-1"></i>開催予定
                            @elseif($schedule->status == 'cancelled')
                                <i class="fas fa-times-circle mr-1"></i>キャンセル
                            @elseif($schedule->status == 'completed')
                                <i class="fas fa-check-circle mr-1"></i>終了
                            @endif
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">表示設定</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($schedule->is_visible) bg-green-100 text-green-800 @else bg-gray-100 text-gray-800 @endif">
                            @if($schedule->is_visible)
                                <i class="fas fa-eye mr-1"></i>表示中
                            @else
                                <i class="fas fa-eye-slash mr-1"></i>非表示
                            @endif
                        </span>
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="text-xl font-semibold text-gray-800 border-b pb-2">開催情報</h2>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600">開始日時</label>
                        <p class="text-lg text-gray-800">
                            <i class="fas fa-calendar-alt mr-2 text-konkatsu-primary"></i>
                            {{ $schedule->start_datetime->format('Y年m月d日（D） H:i') }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">終了日時</label>
                        <p class="text-lg text-gray-800">
                            <i class="fas fa-calendar-alt mr-2 text-konkatsu-primary"></i>
                            {{ $schedule->end_datetime->format('Y年m月d日（D） H:i') }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">所要時間</label>
                        <p class="text-lg text-gray-800">
                            <i class="fas fa-clock mr-2 text-konkatsu-primary"></i>
                            {{ $schedule->start_datetime->diffInHours($schedule->end_datetime) }}時間
                            {{ $schedule->start_datetime->diffInMinutes($schedule->end_datetime) % 60 }}分
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">定員</label>
                        <p class="text-lg text-gray-800">
                            <i class="fas fa-users mr-2 text-konkatsu-primary"></i>
                            {{ $schedule->max_participants }}名
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">現在の予約数</label>
                        <p class="text-lg font-semibold {{ $schedule->current_bookings >= $schedule->max_participants ? 'text-red-600' : 'text-gray-800' }}">
                            <i class="fas fa-user-check mr-2 text-konkatsu-primary"></i>
                            {{ $schedule->current_bookings }}名 / {{ $schedule->max_participants }}名
                            @if($schedule->current_bookings >= $schedule->max_participants)
                                <span class="text-sm text-red-600 font-normal">（満席）</span>
                            @endif
                        </p>
                    </div>

                    @if($schedule->special_price)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">特別価格</label>
                        <p class="text-lg text-gray-800">
                            <i class="fas fa-yen-sign mr-2 text-konkatsu-primary"></i>
                            {{ number_format($schedule->special_price) }}円
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- 特記事項 -->
            @if($schedule->special_notes)
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">特記事項</h2>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-gray-700 whitespace-pre-line">{{ $schedule->special_notes }}</p>
                </div>
            </div>
            @endif

            <!-- 予約一覧 -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">
                    予約一覧 
                    <span class="text-sm font-normal text-gray-600">
                        ({{ $schedule->bookings->count() }}件)
                    </span>
                </h2>
                
                @if($schedule->bookings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">予約者</th>
                                    <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メールアドレス</th>
                                    <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">予約日時</th>
                                    <th class="px-6 py-3 border-b border-gray-200 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($schedule->bookings as $booking)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $booking->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $booking->created_at->format('Y/m/d H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($booking->status == 'confirmed') bg-green-100 text-green-800
                                            @elseif($booking->status == 'cancelled') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500">まだ予約がありません</p>
                    </div>
                @endif
            </div>

            <!-- アクションボタン -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <div class="flex space-x-4">
                    <a href="{{ route('admin.schedules.edit', $schedule) }}" 
                       class="bg-konkatsu-primary text-white px-6 py-2 rounded-md hover:bg-konkatsu-accent">
                        <i class="fas fa-edit mr-2"></i>
                        編集
                    </a>
                    
                    @if($schedule->bookings->count() == 0)
                    <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" 
                          onsubmit="return confirm('このスケジュールを削除してもよろしいですか？')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i>
                            削除
                        </button>
                    </form>
                    @endif
                </div>

                <div class="text-sm text-gray-500">
                    <p>作成日時: {{ $schedule->created_at->format('Y/m/d H:i') }}</p>
                    <p>更新日時: {{ $schedule->updated_at->format('Y/m/d H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection