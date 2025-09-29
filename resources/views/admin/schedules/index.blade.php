@extends('admin.layouts.app')

@section('title', 'スケジュール管理')

@section('page-title', 'スケジュール管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <p class="text-gray-600">講座の開催スケジュール管理</p>
    </div>
    <a href="{{ route('admin.schedules.create') }}" 
       class="admin-primary-green text-white px-4 py-2 rounded-lg hover:shadow-md transition-all flex items-center">
        <i class="fas fa-plus mr-2"></i>
        新規スケジュール追加
    </a>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
    <div class="p-4">
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">開催期間</label>
                <select name="period" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                    <option value="">すべて</option>
                    <option value="upcoming" {{ request('period') == 'upcoming' ? 'selected' : '' }}>今後の開催</option>
                    <option value="past" {{ request('period') == 'past' ? 'selected' : '' }}>過去の開催</option>
                    <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>本日</option>
                    <option value="this_week" {{ request('period') == 'this_week' ? 'selected' : '' }}>今週</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ステータス</label>
                <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                    <option value="">すべて</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>開催予定</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>開催完了</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>キャンセル</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">表示設定</label>
                <select name="visibility" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                    <option value="">すべて</option>
                    <option value="visible" {{ request('visibility') == 'visible' ? 'selected' : '' }}>公開中</option>
                    <option value="hidden" {{ request('visibility') == 'hidden' ? 'selected' : '' }}>非公開</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="admin-primary-green text-white px-4 py-2 rounded-md text-sm hover:shadow-md transition-all">
                    <i class="fas fa-search mr-1"></i>
                    絞り込み
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="ml-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-md text-sm hover:bg-gray-200 transition-colors">
                    リセット
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Schedules List -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">スケジュール一覧</h3>
            <div class="text-sm text-gray-500">
                {{ $schedules->total() }} 件中 {{ $schedules->firstItem() ?? 0 }} - {{ $schedules->lastItem() ?? 0 }} 件を表示
            </div>
        </div>
    </div>

    @if($schedules->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">講座・日程</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">講師</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">会場</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">定員/予約</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">料金</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($schedules as $schedule)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $schedule->seminar->title }}</p>
                                    <p class="text-sm text-gray-600 mt-1">
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ $schedule->start_datetime->format('Y年m月d日 (D)') }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $schedule->start_datetime->format('H:i') }} - {{ $schedule->end_datetime->format('H:i') }}
                                    </p>
                                    @if($schedule->special_notes)
                                        <p class="text-xs text-orange-600 mt-1">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            {{ Str::limit($schedule->special_notes, 40) }}
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-user text-purple-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm text-gray-900">{{ $schedule->instructor->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $schedule->venue->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <span class="text-sm text-gray-900">{{ $schedule->bookings_count }}/{{ $schedule->max_participants }}</span>
                                    <div class="ml-2 w-16 bg-gray-200 rounded-full h-2">
                                        @php
                                            $percentage = $schedule->max_participants > 0 ? ($schedule->bookings_count / $schedule->max_participants) * 100 : 0;
                                        @endphp
                                        <div class="h-2 rounded-full {{ $percentage >= 90 ? 'bg-red-500' : ($percentage >= 70 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                             style="width: {{ min($percentage, 100) }}%"></div>
                                    </div>
                                </div>
                                @if($percentage >= 90)
                                    <p class="text-xs text-red-600 mt-1">満席近し</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($schedule->special_price)
                                    <div>
                                        <span class="text-red-600 font-medium">¥{{ number_format($schedule->special_price) }}</span>
                                        <div class="text-xs text-gray-500 line-through">¥{{ number_format($schedule->seminar->price) }}</div>
                                    </div>
                                @else
                                    ¥{{ number_format($schedule->seminar->price) }}
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col space-y-1">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ 
                                        $schedule->status === 'scheduled' ? 'bg-blue-100 text-blue-800' : 
                                        ($schedule->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') 
                                    }}">
                                        {{ 
                                            $schedule->status === 'scheduled' ? '開催予定' : 
                                            ($schedule->status === 'completed' ? '開催完了' : 'キャンセル') 
                                        }}
                                    </span>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $schedule->is_visible ? 'admin-secondary-green' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $schedule->is_visible ? '公開中' : '非公開' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.schedules.show', $schedule) }}"
                                       class="material-btn bg-blue-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold text-sm"
                                       title="詳細">
                                        <i class="fas fa-eye mr-2"></i> 詳細
                                    </a>
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}"
                                       class="material-btn bg-green-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all font-semibold text-sm"
                                       title="編集">
                                        <i class="fas fa-edit mr-2"></i> 編集
                                    </a>
                                    @if($schedule->bookings_count == 0)
                                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}"
                                              class="inline" onsubmit="return confirm('本当に削除しますか？')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="material-btn bg-red-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-red-700 transition-all font-semibold text-sm"
                                                    title="削除">
                                                <i class="fas fa-trash mr-2"></i> 削除
                                            </button>
                                        </form>
                                    @else
                                        <span class="material-btn bg-gray-300 text-gray-500 flex items-center px-4 py-2 rounded-lg shadow font-semibold text-sm cursor-not-allowed" title="予約が存在するため削除できません">
                                            <i class="fas fa-trash mr-2"></i> 削除不可
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($schedules->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $schedules->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <i class="fas fa-calendar-alt text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-500 text-lg">スケジュールがありません</p>
            <a href="{{ route('admin.schedules.create') }}" 
               class="mt-4 inline-block admin-primary-green text-white px-6 py-2 rounded-lg hover:shadow-md transition-all">
                最初のスケジュールを作成
            </a>
        </div>
    @endif
</div>
@endsection