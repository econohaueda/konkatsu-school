@extends('admin.layouts.app')

@section('title', 'スコア管理: ' . $user->name)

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
                    <a href="{{ route('admin.users.show', $user) }}" class="text-gray-700 hover:text-blue-600">{{ $user->name }}</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-gray-500">スコア管理</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 現在のスコア更新フォーム -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900">スコア更新</h2>
                <div class="text-sm text-gray-500">
                    会員: <span class="font-medium">{{ $user->name }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.update-scores', $user) }}">
                @csrf
                <div class="space-y-6">
                    @foreach([
                        'communication' => 'コミュニケーション',
                        'grooming' => '身だしなみ', 
                        'manner' => 'マナー',
                        'conversation' => '会話力',
                        'consideration' => '気配り',
                        'proactivity' => '積極性'
                    ] as $key => $label)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ $label }}</label>
                            <div class="flex items-center space-x-4">
                                <input
                                    type="range"
                                    name="{{ $key }}"
                                    id="{{ $key }}"
                                    min="0"
                                    max="100"
                                    value="{{ old($key, $currentScores[$key]) }}"
                                    class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider"
                                    oninput="updateScoreDisplay('{{ $key }}', this.value)"
                                >
                                <div class="w-16 text-center">
                                    <span id="{{ $key }}_display" class="text-lg font-bold text-blue-600">{{ old($key, $currentScores[$key]) }}</span>
                                </div>
                            </div>
                            @error($key)
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">メモ</label>
                        <textarea
                            name="note"
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="スコア更新の理由や改善点など..."
                        >{{ old('note') }}</textarea>
                        @error('note')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="text-sm text-gray-500">
                            総合スコア: <span id="total_score" class="font-bold text-lg text-blue-600">{{ number_format(array_sum($currentScores) / 6, 1) }}</span>
                        </div>
                        <button
                            type="submit"
                            class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors"
                        >
                            <i class="fas fa-save mr-2"></i>スコアを更新
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- スコア履歴 -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6">スコア履歴</h3>
            
            <div class="space-y-4">
                @forelse($scoreHistory as $score)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-lg font-medium text-gray-900">
                            総合: {{ number_format(($score['communication'] + $score['grooming'] + $score['manner'] + $score['conversation'] + $score['consideration'] + $score['proactivity']) / 6, 1) }}
                        </div>
                        <div class="text-sm text-gray-500">{{ $score['date'] }}</div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        @foreach([
                            'communication' => 'コミュニケーション',
                            'grooming' => '身だしなみ',
                            'manner' => 'マナー',
                            'conversation' => '会話力',
                            'consideration' => '気配り',
                            'proactivity' => '積極性'
                        ] as $key => $label)
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">{{ $label }}:</span>
                                <div class="flex items-center space-x-2">
                                    <div class="w-12 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $score[$key] }}%"></div>
                                    </div>
                                    <span class="font-medium w-8 text-right">{{ $score[$key] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-500 py-8">
                    <i class="fas fa-chart-line text-4xl text-gray-300 mb-4"></i>
                    <p>スコア履歴がありません</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function updateScoreDisplay(key, value) {
    document.getElementById(key + '_display').textContent = value;
    updateTotalScore();
}

function updateTotalScore() {
    const scores = ['communication', 'grooming', 'manner', 'conversation', 'consideration', 'proactivity'];
    let total = 0;
    
    scores.forEach(score => {
        total += parseInt(document.getElementById(score).value);
    });
    
    const average = (total / scores.length).toFixed(1);
    document.getElementById('total_score').textContent = average;
}

// スライダーのスタイル
document.querySelectorAll('.slider').forEach(slider => {
    slider.addEventListener('input', function() {
        const value = (this.value - this.min) / (this.max - this.min) * 100;
        this.style.background = `linear-gradient(to right, #3B82F6 0%, #3B82F6 ${value}%, #E5E7EB ${value}%, #E5E7EB 100%)`;
    });
    
    // 初期値の適用
    const value = (slider.value - slider.min) / (slider.max - slider.min) * 100;
    slider.style.background = `linear-gradient(to right, #3B82F6 0%, #3B82F6 ${value}%, #E5E7EB ${value}%, #E5E7EB 100%)`;
});
</script>
@endsection