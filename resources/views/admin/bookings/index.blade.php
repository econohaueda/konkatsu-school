@extends('admin.layouts.app')

@section('title', '予約管理')
@section('page-title', '予約管理')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">予約一覧</h1>
    <table class="min-w-full divide-y divide-gray-200 bg-white rounded-lg shadow">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">講座</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ユーザー</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">日付</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($bookings as $booking)
            <tr>
                <td class="px-6 py-4">{{ $booking->seminar->title ?? '-' }}</td>
                <td class="px-6 py-4">{{ $booking->user->name ?? '-' }}</td>
                <td class="px-6 py-4">{{ $booking->schedule->start_datetime->format('Y-m-d H:i') ?? '-' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ $booking->status }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="material-btn bg-blue-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold text-sm" title="詳細">
                            <i class="fas fa-eye mr-2"></i> 詳細
                        </a>
                        <a href="{{ route('admin.bookings.edit', $booking) }}" class="material-btn bg-green-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all font-semibold text-sm" title="編集">
                            <i class="fas fa-edit mr-2"></i> 編集
                        </a>
                        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" class="inline" onsubmit="return confirm('本当に削除しますか？')">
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
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">予約がありません</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('title', '予約管理')

@section('page-title', '予約管理')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-check text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">今月の予約数</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_bookings'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">確定済み</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['confirmed_bookings'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">待機中</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_bookings'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-yen-sign text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">今月の売上</p>
                    <p class="text-2xl font-semibold text-gray-900">¥{{ number_format($stats['total_revenue'] ?? 0) }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">ステータス</label>
                    <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="">すべて</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>待機中</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>確定済み</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>キャンセル</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>完了</option>
                    </select>
                </div>
                
                <div>
                    <label for="seminar_id" class="block text-sm font-medium text-gray-700 mb-1">講座</label>
                    <select name="seminar_id" id="seminar_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="">すべて</option>
                        @foreach($seminars ?? [] as $seminar)
                            <option value="{{ $seminar->id }}" {{ request('seminar_id') == $seminar->id ? 'selected' : '' }}>
                                {{ $seminar->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">開始日</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                </div>
                
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">終了日</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                </div>
            </div>
            
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <button type="submit" class="admin-primary-green text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-search mr-2"></i>フィルター
                    </button>
                    <a href="{{ route('admin.bookings.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                        <i class="fas fa-times mr-2"></i>リセット
                    </a>
                </div>
                
                <div class="flex items-center space-x-2">
                </div>
            </div>
        </form>
    </div>
    
    <!-- Bookings List -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">
                予約一覧
                @if($bookings->total() > 0)
                    <span class="text-sm text-gray-500 ml-2">({{ number_format($bookings->total()) }}件)</span>
                @endif
            </h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            予約番号
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            利用者
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            講座・スケジュール
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            開催日時
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            料金
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            ステータス
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            予約日
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            操作
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#{{ $booking->booking_number ?? $booking->id }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $booking->user->name ?? '不明' }}</div>
                                    <div class="text-sm text-gray-500">{{ $booking->user->email ?? 'メール不明' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $booking->schedule->seminar->title ?? '講座不明' }}</div>
                            <div class="text-sm text-gray-500">
                                講師: {{ $booking->schedule->instructor->name ?? '不明' }} |
                                会場: {{ $booking->schedule->venue->name ?? '不明' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ optional($booking->schedule->start_datetime)->format('Y/m/d') }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ optional($booking->schedule->start_datetime)->format('H:i') }} -
                                {{ optional($booking->schedule->end_datetime)->format('H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">¥{{ number_format($booking->price ?? 0) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                            $statusConfig = [
                                'pending' => ['class' => 'bg-yellow-100 text-yellow-800', 'icon' => 'clock', 'text' => '待機中'],
                                'confirmed' => ['class' => 'bg-green-100 text-green-800', 'icon' => 'check-circle', 'text' => '確定済み'],
                                'cancelled' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'times-circle', 'text' => 'キャンセル'],
                                'completed' => ['class' => 'bg-blue-100 text-blue-800', 'icon' => 'check-double', 'text' => '完了']
                            ];
                            $config = $statusConfig[$booking->status] ?? $statusConfig['pending'];
                            @endphp
                            
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $config['class'] }}">
                                <i class="fas fa-{{ $config['icon'] }} mr-1"></i>
                                {{ $config['text'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $booking->created_at->format('Y/m/d') }}</div>
                            <div class="text-sm text-gray-500">{{ $booking->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                   class="material-btn bg-blue-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-all font-semibold text-sm" title="詳細">
                                    <i class="fas fa-eye mr-2"></i> 詳細
                                </a>
                                @if($booking->status === 'pending')
                                    <button data-booking-id="{{ $booking->id }}" data-status="confirmed"
                                            class="material-btn bg-green-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all font-semibold text-sm" title="承認">
                                        <i class="fas fa-check mr-2"></i> 承認
                                    </button>
                                    <button data-booking-id="{{ $booking->id }}" data-status="cancelled"
                                            class="material-btn bg-red-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-red-700 transition-all font-semibold text-sm" title="キャンセル">
                                        <i class="fas fa-times mr-2"></i> キャンセル
                                    </button>
                                @endif
                                @if(in_array($booking->status, ['confirmed', 'completed']))
                                    <a href="{{ route('admin.bookings.edit', $booking) }}"
                                       class="material-btn bg-green-600 text-white flex items-center px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-all font-semibold text-sm" title="編集">
                                        <i class="fas fa-edit mr-2"></i> 編集
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" class="inline" onsubmit="return confirm('本当に削除しますか？')">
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
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-calendar-times text-3xl mb-3 text-gray-300"></i>
                            <p>条件に該当する予約がありません</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($bookings->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $bookings->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Status update function
function updateBookingStatus(bookingId, status) {
    const statusText = {
        'confirmed': '承認',
        'cancelled': 'キャンセル'
    };
    
    if (confirm(`この予約を${statusText[status]}してもよろしいですか？`)) {
        fetch(`/admin/bookings/${bookingId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('エラーが発生しました: ' + (data.message || '不明なエラー'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('通信エラーが発生しました');
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Status update event handlers
    document.querySelectorAll('.status-btn').forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.getAttribute('data-booking-id');
            const status = this.getAttribute('data-status');
            updateBookingStatus(bookingId, status);
        });
    });
    
    // Auto-submit filter form on change
    const filterInputs = document.querySelectorAll('#status, #seminar_id, #date_from, #date_to');
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Optional: Auto-submit on change (remove if you prefer manual submit)
            // this.form.submit();
        });
    });
});
</script>
@endpush
@endsection