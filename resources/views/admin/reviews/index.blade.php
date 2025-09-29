@extends('admin.layouts.app')

@section('title', 'レビュー管理')

@section('page-title', 'レビュー管理')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-star text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">総レビュー数</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_reviews'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-thumbs-up text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">平均評価</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['average_rating'] ?? 0, 1) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-eye text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">公開中</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['published_reviews'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">承認待ち</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_reviews'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">公開状態</label>
                    <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="">すべて</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>公開中</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>承認待ち</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>却下</option>
                    </select>
                </div>
                
                <div>
                    <label for="rating" class="block text-sm font-medium text-gray-700 mb-1">評価</label>
                    <select name="rating" id="rating" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="">すべて</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>★★★★★ (5)</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>★★★★☆ (4)</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>★★★☆☆ (3)</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>★★☆☆☆ (2)</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>★☆☆☆☆ (1)</option>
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
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">キーワード検索</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"
                           placeholder="レビュー内容を検索...">
                </div>
            </div>
            
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <button type="submit" class="admin-primary-green text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-search mr-2"></i>フィルター
                    </button>
                    <a href="{{ route('admin.reviews.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                        <i class="fas fa-times mr-2"></i>リセット
                    </a>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button type="button" class="bg-green-100 text-green-700 px-4 py-2 rounded-lg hover:bg-green-200" onclick="bulkAction('approve')">
                        <i class="fas fa-check mr-2"></i>選択項目を承認
                    </button>
                    <button type="button" class="bg-red-100 text-red-700 px-4 py-2 rounded-lg hover:bg-red-200" onclick="bulkAction('reject')">
                        <i class="fas fa-times mr-2"></i>選択項目を却下
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Reviews List -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">
                    レビュー一覧
                    @if($reviews->total() > 0)
                        <span class="text-sm text-gray-500 ml-2">({{ number_format($reviews->total()) }}件)</span>
                    @endif
                </h3>
                
                <label class="flex items-center">
                    <input type="checkbox" id="select-all" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-600">すべて選択</span>
                </label>
            </div>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($reviews as $review)
            <div class="p-6 hover:bg-gray-50">
                <div class="flex items-start justify-between">
                    <div class="flex items-start space-x-4 flex-1">
                        <input type="checkbox" class="review-checkbox mt-2 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" value="{{ $review->id }}">
                        
                        <div class="flex-1">
                            <!-- Header Info -->
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $review->user->name ?? '匿名' }}</p>
                                        <p class="text-xs text-gray-500">{{ $review->created_at->format('Y/m/d H:i') }}</p>
                                    </div>
                                    
                                    <!-- Rating -->
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= ($review->rating ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                        <span class="ml-2 text-sm text-gray-600">({{ $review->rating ?? 0 }}.0)</span>
                                    </div>
                                </div>
                                
                                <!-- Status -->
                                @php
                                $statusConfig = [
                                    'published' => ['class' => 'bg-green-100 text-green-800', 'icon' => 'eye', 'text' => '公開中'],
                                    'pending' => ['class' => 'bg-yellow-100 text-yellow-800', 'icon' => 'clock', 'text' => '承認待ち'],
                                    'rejected' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'eye-slash', 'text' => '却下']
                                ];
                                $config = $statusConfig[$review->status] ?? $statusConfig['pending'];
                                @endphp
                                
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $config['class'] }}">
                                    <i class="fas fa-{{ $config['icon'] }} mr-1"></i>
                                    {{ $config['text'] }}
                                </span>
                            </div>
                            
                            <!-- Seminar Info -->
                            <div class="mb-3 p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-chalkboard-teacher mr-2"></i>
                                    <span class="font-medium">{{ $review->seminar->title ?? '講座情報なし' }}</span>
                                    @if($review->instructor)
                                        <span class="mx-2">|</span>
                                        <i class="fas fa-user mr-1"></i>
                                        <span>{{ $review->instructor->name }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Review Content -->
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-gray-900 mb-2">{{ $review->title ?? '(タイトルなし)' }}</h4>
                                <div class="text-sm text-gray-700 prose prose-sm max-w-none">
                                    {{ $review->comment ?? 'コメントなし' }}
                                </div>
                            </div>
                            
                            <!-- Admin Notes (if any) -->
                            @if($review->admin_notes)
                            <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                                <p class="text-xs font-medium text-blue-700 mb-1">管理者メモ:</p>
                                <p class="text-sm text-blue-800">{{ $review->admin_notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center space-x-2 ml-4">
                        @if($review->status === 'pending')
                            <button class="action-btn bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200"
                                    data-review-id="{{ $review->id }}" data-action="approve">
                                <i class="fas fa-check mr-1"></i>承認
                            </button>
                            <button class="action-btn bg-red-100 text-red-700 px-3 py-1 rounded-lg hover:bg-red-200"
                                    data-review-id="{{ $review->id }}" data-action="reject">
                                <i class="fas fa-times mr-1"></i>却下
                            </button>
                        @elseif($review->status === 'published')
                            <button class="action-btn bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg hover:bg-yellow-200"
                                    data-review-id="{{ $review->id }}" data-action="hide">
                                <i class="fas fa-eye-slash mr-1"></i>非公開
                            </button>
                        @elseif($review->status === 'rejected')
                            <button class="action-btn bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200"
                                    data-review-id="{{ $review->id }}" data-action="approve">
                                <i class="fas fa-check mr-1"></i>承認
                            </button>
                        @endif
                        
                        <button class="notes-btn text-gray-400 hover:text-gray-600"
                                data-review-id="{{ $review->id }}" data-notes="{{ $review->admin_notes ?? '' }}">
                            <i class="fas fa-sticky-note" title="メモ"></i>
                        </button>
                        
                        <button class="delete-btn text-gray-400 hover:text-red-600"
                                data-review-id="{{ $review->id }}">
                            <i class="fas fa-trash" title="削除"></i>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-comments text-3xl mb-3 text-gray-300"></i>
                <p>条件に該当するレビューがありません</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($reviews->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $reviews->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Notes Modal -->
<div id="notes-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">管理者メモ</h3>
            <textarea id="admin-notes" rows="4" 
                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"
                      placeholder="このレビューに関するメモを入力..."></textarea>
            <div class="flex items-center justify-end space-x-3 mt-4">
                <button id="cancel-notes" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                    キャンセル
                </button>
                <button id="save-notes" class="admin-primary-green text-white px-4 py-2 rounded-lg">
                    保存
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentReviewId = null;

// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.review-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Individual action buttons
document.querySelectorAll('.action-btn').forEach(button => {
    button.addEventListener('click', function() {
        const reviewId = this.getAttribute('data-review-id');
        const action = this.getAttribute('data-action');
        updateReviewStatus(reviewId, action);
    });
});

// Notes buttons
document.querySelectorAll('.notes-btn').forEach(button => {
    button.addEventListener('click', function() {
        const reviewId = this.getAttribute('data-review-id');
        const currentNotes = this.getAttribute('data-notes');
        showNotesModal(reviewId, currentNotes);
    });
});

// Delete buttons
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function() {
        const reviewId = this.getAttribute('data-review-id');
        deleteReview(reviewId);
    });
});

// Notes modal functionality
function showNotesModal(reviewId, currentNotes) {
    currentReviewId = reviewId;
    document.getElementById('admin-notes').value = currentNotes;
    document.getElementById('notes-modal').classList.remove('hidden');
}

document.getElementById('cancel-notes').addEventListener('click', function() {
    document.getElementById('notes-modal').classList.add('hidden');
    currentReviewId = null;
});

document.getElementById('save-notes').addEventListener('click', function() {
    const notes = document.getElementById('admin-notes').value;
    saveAdminNotes(currentReviewId, notes);
});

// Functions
function updateReviewStatus(reviewId, action) {
    const actionText = {
        'approve': '承認',
        'reject': '却下',
        'hide': '非公開にする'
    };
    
    if (confirm(`このレビューを${actionText[action]}してもよろしいですか？`)) {
        fetch(`/admin/reviews/${reviewId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ action: action })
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

function bulkAction(action) {
    const selectedCheckboxes = document.querySelectorAll('.review-checkbox:checked');
    const reviewIds = Array.from(selectedCheckboxes).map(cb => cb.value);
    
    if (reviewIds.length === 0) {
        alert('レビューを選択してください。');
        return;
    }
    
    const actionText = {
        'approve': '承認',
        'reject': '却下'
    };
    
    if (confirm(`選択した${reviewIds.length}件のレビューを${actionText[action]}してもよろしいですか？`)) {
        fetch('/admin/reviews/bulk-action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ 
                review_ids: reviewIds,
                action: action 
            })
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

function saveAdminNotes(reviewId, notes) {
    fetch(`/admin/reviews/${reviewId}/notes`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ admin_notes: notes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('notes-modal').classList.add('hidden');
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

function deleteReview(reviewId) {
    if (confirm('このレビューを完全に削除してもよろしいですか？\nこの操作は取り消せません。')) {
        fetch(`/admin/reviews/${reviewId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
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

// Close modal when clicking outside
document.getElementById('notes-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        currentReviewId = null;
    }
});
</script>
@endpush
@endsection