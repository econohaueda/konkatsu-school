@extends('admin.layouts.app')

@section('title', '講座詳細')
@section('page-title', '講座詳細')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ $seminar->title }}</h1>
        <p class="text-gray-600 mt-2">{{ $seminar->description }}</p>
        <div class="mt-4 flex gap-4">
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">料金: ¥{{ number_format($seminar->price) }}</span>
            <span class="bg-green-100 text-green-800 px-3 py-1 rounded">時間: {{ $seminar->duration_minutes }}分</span>
            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded">定員: {{ $seminar->max_participants }}名</span>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">この講座のスケジュール一覧</h2>
        <a href="{{ route('admin.schedules.create', ['seminar_id' => $seminar->id]) }}" class="material-btn bg-green-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all font-semibold text-sm mb-4">
            <i class="fas fa-plus mr-2"></i> スケジュール追加
        </a>
        <table class="min-w-full divide-y divide-gray-200 bg-white rounded-lg shadow">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">日付</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">時間</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">公開状態</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($seminar->schedules as $schedule)
                <tr>
                    <td class="px-6 py-4">{{ $schedule->start_datetime->format('Y-m-d') }}</td>
                    <td class="px-6 py-4">{{ $schedule->start_datetime->format('H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $schedule->is_visible ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $schedule->is_visible ? '公開中' : '非公開' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="material-btn bg-blue-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold text-sm" title="編集">
                                <i class="fas fa-edit mr-2"></i> 編集
                            </a>
                            <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" class="inline" onsubmit="return confirm('本当に削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="material-btn bg-red-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-red-700 transition-all font-semibold text-sm" title="削除">
                                    <i class="fas fa-trash mr-2"></i> 削除
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">スケジュールがありません</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('admin.seminars.index') }}" class="material-btn bg-gray-300 text-gray-800 flex items-center px-4 py-2 rounded-lg shadow hover:bg-gray-400 transition-all font-semibold text-sm">
        <i class="fas fa-arrow-left mr-2"></i> 講座一覧へ戻る
    </a>
</div>
@endsection
