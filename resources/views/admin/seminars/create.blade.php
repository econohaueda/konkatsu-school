@extends('admin.layouts.app')

@section('title', '新規講座作成')

@section('page-title', '新規講座作成')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.seminars.store') }}" class="space-y-8">
        @csrf
        
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                基本情報
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        講座名 <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('title') border-red-300 @enderror"
                           value="{{ old('title') }}" required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        料金（円） <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="price" name="price" min="0" step="100"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('price') border-red-300 @enderror"
                           value="{{ old('price') }}" required>
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="difficulty_level" class="block text-sm font-medium text-gray-700 mb-2">
                        難易度 <span class="text-red-500">*</span>
                    </label>
                    <select id="difficulty_level" name="difficulty_level" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('difficulty_level') border-red-300 @enderror" required>
                        <option value="">選択してください</option>
                        <option value="beginner" {{ old('difficulty_level') == 'beginner' ? 'selected' : '' }}>初級</option>
                        <option value="intermediate" {{ old('difficulty_level') == 'intermediate' ? 'selected' : '' }}>中級</option>
                        <option value="advanced" {{ old('difficulty_level') == 'advanced' ? 'selected' : '' }}>上級</option>
                    </select>
                    @error('difficulty_level')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="duration_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                        講座時間（分） <span class="text-red-500">*</span>
                    </label>
                    <select id="duration_minutes" name="duration_minutes" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('duration_minutes') border-red-300 @enderror" required>
                        <option value="">選択してください</option>
                        <option value="60" {{ old('duration_minutes') == 60 ? 'selected' : '' }}>60分</option>
                        <option value="90" {{ old('duration_minutes') == 90 ? 'selected' : '' }}>90分</option>
                        <option value="120" {{ old('duration_minutes') == 120 ? 'selected' : '' }}>120分</option>
                        <option value="180" {{ old('duration_minutes') == 180 ? 'selected' : '' }}>180分</option>
                        <option value="240" {{ old('duration_minutes') == 240 ? 'selected' : '' }}>240分</option>
                    </select>
                    @error('duration_minutes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">
                        定員 <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="max_participants" name="max_participants" min="1" max="100"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('max_participants') border-red-300 @enderror"
                           value="{{ old('max_participants', 20) }}" required>
                    @error('max_participants')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Content Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-file-alt mr-2 text-green-500"></i>
                講座内容
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        講座説明 <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="5"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('description') border-red-300 @enderror"
                              placeholder="講座の詳細な説明を入力してください..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="overview" class="block text-sm font-medium text-gray-700 mb-2">
                        講座概要
                    </label>
                    <textarea id="overview" name="overview" rows="3"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('overview') border-red-300 @enderror"
                              placeholder="講座の簡潔な概要を入力してください...">{{ old('overview') }}</textarea>
                    @error('overview')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Additional Settings -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-cog mr-2 text-purple-500"></i>
                追加設定
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="image_url" class="block text-sm font-medium text-gray-700 mb-2">
                        講座画像URL
                    </label>
                    <input type="url" id="image_url" name="image_url"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('image_url') border-red-300 @enderror"
                           value="{{ old('image_url') }}" placeholder="https://example.com/image.jpg">
                    @error('image_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">講座一覧で表示される画像のURLを入力してください</p>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked
                           class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        公開する
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.seminars.index') }}" 
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                キャンセル
            </a>
            <button type="submit" 
                    class="admin-primary-green text-white px-6 py-2 rounded-lg hover:shadow-md transition-all">
                <i class="fas fa-save mr-2"></i>
                講座を作成
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Real-time slug generation
document.getElementById('title').addEventListener('input', function() {
    // This could be used to generate a preview of the slug
});

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const description = document.getElementById('description').value.trim();
        const price = document.getElementById('price').value;
        
        if (!title || !description || !price) {
            e.preventDefault();
            alert('必須項目を入力してください。');
        }
    });
});
</script>
@endpush
@endsection