@extends('admin.layouts.app')

@section('title', '講座編集')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">講座・イベント編集</h1>
        <a href="{{ route('admin.seminars.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>一覧に戻る
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.seminars.update', $seminar) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">タイトル *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $seminar->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="difficulty_level" class="block text-sm font-medium text-gray-700 mb-2">難易度 *</label>
                    <select id="difficulty_level" name="difficulty_level" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('difficulty_level') border-red-500 @enderror">
                        <option value="beginner" {{ old('difficulty_level', $seminar->difficulty_level) == 'beginner' ? 'selected' : '' }}>初級</option>
                        <option value="intermediate" {{ old('difficulty_level', $seminar->difficulty_level) == 'intermediate' ? 'selected' : '' }}>中級</option>
                        <option value="advanced" {{ old('difficulty_level', $seminar->difficulty_level) == 'advanced' ? 'selected' : '' }}>上級</option>
                    </select>
                    @error('difficulty_level')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="duration_minutes" class="block text-sm font-medium text-gray-700 mb-2">所要時間（分） *</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $seminar->duration_minutes) }}" min="30" max="480" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('duration_minutes') border-red-500 @enderror">
                    @error('duration_minutes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">定員 *</label>
                    <input type="number" id="max_participants" name="max_participants" value="{{ old('max_participants', $seminar->max_participants) }}" min="1" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('max_participants') border-red-500 @enderror">
                    @error('max_participants')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">料金（円） *</label>
                    <input type="number" id="price" name="price" value="{{ old('price', (int) $seminar->price) }}" min="0" step="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('price') border-red-500 @enderror">
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">詳細説明 *</label>
                <textarea id="description" name="description" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $seminar->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label for="overview" class="block text-sm font-medium text-gray-700 mb-2">概要</label>
                <textarea id="overview" name="overview" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('overview') border-red-500 @enderror">{{ old('overview', $seminar->overview) }}</textarea>
                @error('overview')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">講座画像アップロード</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="previewImage(event)">
                <div class="mt-2">
                    <div class="mb-2">
                        <span class="block text-sm text-gray-600">登録済み画像</span>
                        @if($seminar->image_url)
                            <img id="registered-image" src="{{ asset('storage/' . $seminar->image_url) }}" alt="登録済み画像" class="h-32 rounded shadow mb-2">
                            <button type="button" class="mt-2 bg-red-500 text-white px-4 py-1 rounded hover:bg-red-600" onclick="removeRegisteredImage()">画像を削除</button>
                            <input type="hidden" id="remove_image" name="remove_image" value="0">
                        @else
                            <span class="text-gray-400 text-sm">画像は登録されていません</span>
                        @endif
                    </div>
                    {{-- プレビュー画像 --}}
                    <img id="preview" src="" alt="新規プレビュー" class="h-32 rounded shadow" style="display:none;">
                </div>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <script>
                function removeRegisteredImage() {
                    if (!confirm('本当に画像を削除しますか？')) return;
                    const reg = document.getElementById('registered-image');
                    const prev = document.getElementById('preview');
                    const removeInput = document.getElementById('remove_image');
                    if (reg) reg.style.display = 'none';
                    if (prev) prev.style.display = 'none';
                    if (removeInput) removeInput.value = '1';
                }
                function previewImage(event) {
                    const input = event.target;
                    const preview = document.getElementById('preview');
                    const registered = document.getElementById('registered-image');
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                            if (registered) registered.style.display = 'none';
                        }
                        reader.readAsDataURL(input.files[0]);
                    } else {
                        preview.src = '';
                        preview.style.display = 'none';
                        if (registered) registered.style.display = 'block';
                    }
                }
                </script>
            </div>

            <div class="mt-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $seminar->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-700">アクティブ状態</span>
                </label>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.seminars.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">キャンセル</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">更新</button>
            </div>
        </form>
    </div>
</div>
@endsection