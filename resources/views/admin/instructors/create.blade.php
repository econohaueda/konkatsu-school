@extends('admin.layouts.app')

@section('title', '講師追加')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">新しい講師を追加</h1>
        <a href="{{ route('admin.instructors.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>一覧に戻る
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.instructors.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">講師名 *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="specialization" class="block text-sm font-medium text-gray-700 mb-2">専門分野 *</label>
                    <input type="text" id="specialization" name="specialization" value="{{ old('specialization') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('specialization') border-red-500 @enderror">
                    @error('specialization')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="experience_years" class="block text-sm font-medium text-gray-700 mb-2">経験年数 *</label>
                    <input type="number" id="experience_years" name="experience_years" value="{{ old('experience_years') }}" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('experience_years') border-red-500 @enderror">
                    @error('experience_years')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">プロフィール画像</label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('image') border-red-500 @enderror">
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">プロフィール *</label>
                <textarea id="bio" name="bio" rows="6" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('bio') border-red-500 @enderror">{{ old('bio') }}</textarea>
                @error('bio')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label for="certifications" class="block text-sm font-medium text-gray-700 mb-2">資格・認定</label>
                <textarea id="certifications" name="certifications" rows="3" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('certifications') border-red-500 @enderror">{{ old('certifications') }}</textarea>
                @error('certifications')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-700">アクティブ状態</span>
                </label>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.instructors.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                    キャンセル
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    登録
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="specialization" class="block text-sm font-medium text-gray-700 mb-2">
                        専門分野 <span class="text-red-500">*</span>
                    </label>
                    <select id="specialization" name="specialization" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('specialization') border-red-300 @enderror" required>
                        <option value="">専門分野を選択してください</option>
                        <option value="conversation" {{ old('specialization') == 'conversation' ? 'selected' : '' }}>会話術</option>
                        <option value="manners" {{ old('specialization') == 'manners' ? 'selected' : '' }}>マナー</option>
                        <option value="fashion" {{ old('specialization') == 'fashion' ? 'selected' : '' }}>ファッション</option>
                        <option value="psychology" {{ old('specialization') == 'psychology' ? 'selected' : '' }}>心理学</option>
                        <option value="dating" {{ old('specialization') == 'dating' ? 'selected' : '' }}>デート術</option>
                        <option value="marriage" {{ old('specialization') == 'marriage' ? 'selected' : '' }}>結婚相談</option>
                        <option value="communication" {{ old('specialization') == 'communication' ? 'selected' : '' }}>コミュニケーション</option>
                        <option value="self_improvement" {{ old('specialization') == 'self_improvement' ? 'selected' : '' }}>自己改善</option>
                        <option value="other" {{ old('specialization') == 'other' ? 'selected' : '' }}>その他</option>
                    </select>
                    @error('specialization')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Profile -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-id-card mr-2 text-purple-500"></i>
                プロフィール
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
                        自己紹介 <span class="text-red-500">*</span>
                    </label>
                    <textarea id="bio" name="bio" rows="5"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('bio') border-red-300 @enderror"
                              placeholder="経歴、資格、指導方針など..." required>{{ old('bio') }}</textarea>
                    @error('bio')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">受講者にとって親しみやすい内容でお書きください</p>
                </div>
                
                <div>
                    <label for="experience_years" class="block text-sm font-medium text-gray-700 mb-2">
                        指導経験年数
                    </label>
                    <input type="number" id="experience_years" name="experience_years" min="0" max="50"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('experience_years') border-red-300 @enderror"
                           value="{{ old('experience_years', 0) }}">
                    @error('experience_years')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="qualifications" class="block text-sm font-medium text-gray-700 mb-2">
                        資格・認定
                    </label>
                    <textarea id="qualifications" name="qualifications" rows="3"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('qualifications') border-red-300 @enderror"
                              placeholder="心理カウンセラー、マナー講師、ファッションアドバイザーなど...">{{ old('qualifications') }}</textarea>
                    @error('qualifications')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Photo Upload -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-camera mr-2 text-green-500"></i>
                プロフィール写真
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label for="profile_image" class="block text-sm font-medium text-gray-700 mb-2">
                        写真をアップロード
                    </label>
                    <input type="file" id="profile_image" name="profile_image" accept="image/*"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('profile_image') border-red-300 @enderror">
                    @error('profile_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">JPG、PNG形式、2MB以下の画像をアップロードしてください</p>
                </div>
                
                <!-- Preview Area -->
                <div id="image-preview" class="hidden">
                    <img id="preview-img" src="#" alt="プレビュー" class="max-w-xs h-48 object-cover rounded-lg border">
                </div>
            </div>
        </div>
        
        <!-- Settings -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-cog mr-2 text-orange-500"></i>
                設定
            </h3>
            
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">
                            時給（円）
                        </label>
                        <input type="number" id="hourly_rate" name="hourly_rate" min="0" step="100"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('hourly_rate') border-red-300 @enderror"
                               value="{{ old('hourly_rate') }}" placeholder="5000">
                        @error('hourly_rate')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                            初期評価
                        </label>
                        <select id="rating" name="rating" 
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('rating') border-red-300 @enderror">
                            <option value="">評価なし</option>
                            <option value="5.0" {{ old('rating') == '5.0' ? 'selected' : '' }}>★★★★★ (5.0)</option>
                            <option value="4.5" {{ old('rating') == '4.5' ? 'selected' : '' }}>★★★★☆ (4.5)</option>
                            <option value="4.0" {{ old('rating') == '4.0' ? 'selected' : '' }}>★★★★☆ (4.0)</option>
                            <option value="3.5" {{ old('rating') == '3.5' ? 'selected' : '' }}>★★★☆☆ (3.5)</option>
                            <option value="3.0" {{ old('rating') == '3.0' ? 'selected' : '' }}>★★★☆☆ (3.0)</option>
                        </select>
                        @error('rating')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            アクティブ（講座割り当て可能）
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                            注目講師として表示
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.instructors.index') }}" 
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                キャンセル
            </a>
            <button type="submit" 
                    class="admin-primary-green text-white px-6 py-2 rounded-lg hover:shadow-md transition-all">
                <i class="fas fa-user-plus mr-2"></i>
                講師を登録
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInput = document.getElementById('profile_image');
    const previewArea = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewArea.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewArea.classList.add('hidden');
        }
    });
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const requiredFields = ['name', 'email', 'specialization', 'bio'];
        let hasErrors = false;
        
        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            const value = field.value.trim();
            
            if (!value) {
                hasErrors = true;
                field.classList.add('border-red-300');
            } else {
                field.classList.remove('border-red-300');
            }
        });
        
        // Email validation
        const email = document.getElementById('email').value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailRegex.test(email)) {
            hasErrors = true;
            document.getElementById('email').classList.add('border-red-300');
        }
        
        if (hasErrors) {
            e.preventDefault();
            alert('必須項目を正しく入力してください。');
        }
    });
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^\d]/g, '');
        if (value.length >= 7) {
            value = value.replace(/(\d{3})(\d{4})(\d{4})/, '$1-$2-$3');
        } else if (value.length >= 4) {
            value = value.replace(/(\d{3})(\d{4})/, '$1-$2');
        }
        e.target.value = value;
    });
});
</script>
@endpush
@endsection