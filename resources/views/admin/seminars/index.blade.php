@extends('admin.layouts.app')

@section('title', '講座管理')

@section('page-title', '講座管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <p class="text-gray-600">登録されている講座の管理</p>
    </div>
    <a href="{{ route('admin.seminars.create') }}" 
       class="admin-primary-green text-white px-4 py-2 rounded-lg hover:shadow-md transition-all flex items-center">
        <i class="fas fa-plus mr-2"></i>
        新規講座追加
    </a>
</div>

<!-- Seminars List -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">講座一覧</h3>
            <div class="text-sm text-gray-500">
                {{ $seminars->total() }} 件中 {{ $seminars->firstItem() ?? 0 }} - {{ $seminars->lastItem() ?? 0 }} 件を表示
            </div>
        </div>
    </div>

    @if($seminars->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">講座名</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">料金</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">時間</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">定員</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">残席</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">スケジュール数</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">レビュー数</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($seminars as $seminar)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $seminar->title }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($seminar->description, 80) }}</p>
                                    <div class="flex items-center mt-2">
                                        <span class="px-2 py-1 text-xs rounded-full {{ 
                                            $seminar->difficulty_level === 'beginner' ? 'bg-green-100 text-green-800' : 
                                            ($seminar->difficulty_level === 'intermediate' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') 
                                        }}">
                                            {{ 
                                                $seminar->difficulty_level === 'beginner' ? '初級' : 
                                                ($seminar->difficulty_level === 'intermediate' ? '中級' : '上級') 
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                ¥{{ number_format($seminar->price) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $seminar->duration_minutes }}分
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $seminar->max_participants }}名
                                {{-- 残席数: 最も近いスケジュールの残席を表示 --}}
                                @php
                                    $nextSchedule = $seminar->schedules()->where('start_datetime', '>', now())->orderBy('start_datetime')->first();
                                @endphp
                                @if($nextSchedule)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $nextSchedule->availableSlots() }}席
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $seminar->schedules_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ $seminar->reviews_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $seminar->is_active ? 'admin-secondary-green' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $seminar->is_active ? '公開中' : '非公開' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.seminars.show', $seminar) }}"
                                       class="material-btn bg-blue-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold text-sm"
                                       title="詳細">
                                        <i class="fas fa-eye mr-2"></i> 詳細
                                    </a>
                                    <a href="{{ route('admin.seminars.edit', $seminar) }}"
                                       class="material-btn bg-green-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all font-semibold text-sm"
                                       title="編集">
                                        <i class="fas fa-edit mr-2"></i> 編集
                                    </a>
                                    @if($seminar->schedules_count == 0)
                                        <form method="POST" action="{{ route('admin.seminars.destroy', $seminar) }}"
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
                                        <span class="material-btn bg-gray-300 text-gray-500 flex items-center px-4 py-2 rounded-lg shadow font-semibold text-sm cursor-not-allowed" title="スケジュールが存在するため削除できません">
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
        @if($seminars->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $seminars->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <i class="fas fa-graduation-cap text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-500 text-lg">講座がありません</p>
            <a href="{{ route('admin.seminars.create') }}" 
               class="mt-4 inline-block admin-primary-green text-white px-6 py-2 rounded-lg hover:shadow-md transition-all">
                最初の講座を作成
            </a>
        </div>
    @endif
</div>
@endsection