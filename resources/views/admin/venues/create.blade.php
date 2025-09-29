@extends('admin.layouts.app')

@section('title', '新規会場登録')

@section('page-title', '新規会場登録')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.venues.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-building mr-2 text-blue-500"></i>
                基本情報
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        会場名 <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('name') border-red-300 @enderror"
                           value="{{ old('name') }}" required maxlength="255"
                           placeholder="東京婚活センター本校">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            住所 <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address" name="address" rows="3"
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('address') border-red-300 @enderror"
                                  required placeholder="〒100-0001&#10;東京都千代田区千代田1-1&#10;千代田ビル 3F">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                電話番号
                            </label>
                            <input type="tel" id="phone" name="phone" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('phone') border-red-300 @enderror"
                                   value="{{ old('phone') }}" maxlength="20" placeholder="03-1234-5678">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="capacity" class="block text-sm font-medium text-gray-700 mb-2">
                                収容人数 <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="capacity" name="capacity" min="1" max="1000"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('capacity') border-red-300 @enderror"
                                   value="{{ old('capacity', 30) }}" required>
                            @error('capacity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Facilities & Equipment -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-tools mr-2 text-purple-500"></i>
                設備・機材
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        利用可能な設備
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        @php
                        $facilities = [
                            'wifi' => 'Wi-Fi',
                            'projector' => 'プロジェクター',
                            'microphone' => 'マイク',
                            'whiteboard' => 'ホワイトボード',
                            'flipchart' => 'フリップチャート',
                            'air_conditioning' => 'エアコン',
                            'parking' => '駐車場',
                            'accessibility' => '車椅子対応',
                            'kitchen' => 'キッチン',
                            'storage' => '保管庫',
                            'reception' => '受付',
                            'waiting_area' => '待合スペース'
                        ];
                        @endphp
                        
                        @foreach($facilities as $key => $label)
                        <div class="flex items-center">
                            <input type="checkbox" id="facility_{{ $key }}" name="facilities[]" value="{{ $key }}"
                                   class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                   {{ in_array($key, old('facilities', [])) ? 'checked' : '' }}>
                            <label for="facility_{{ $key }}" class="ml-2 text-sm text-gray-900">
                                {{ $label }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div>
                    <label for="equipment_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        設備詳細・特記事項
                    </label>
                    <textarea id="equipment_notes" name="equipment_notes" rows="3"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('equipment_notes') border-red-300 @enderror"
                              placeholder="プロジェクターは4K対応、駐車場は5台まで、など...">{{ old('equipment_notes') }}</textarea>
                    @error('equipment_notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Access Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-map-marker-alt mr-2 text-green-500"></i>
                アクセス情報
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="access_info" class="block text-sm font-medium text-gray-700 mb-2">
                        交通アクセス
                    </label>
                    <textarea id="access_info" name="access_info" rows="4"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('access_info') border-red-300 @enderror"
                              placeholder="JR山手線 東京駅 徒歩5分&#10;東京メトロ丸ノ内線 東京駅 徒歩3分&#10;都バス 東京駅前 徒歩1分">{{ old('access_info') }}</textarea>
                    @error('access_info')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nearest_station" class="block text-sm font-medium text-gray-700 mb-2">
                            最寄り駅
                        </label>
                        <input type="text" id="nearest_station" name="nearest_station" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('nearest_station') border-red-300 @enderror"
                               value="{{ old('nearest_station') }}" placeholder="東京駅">
                        @error('nearest_station')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="walking_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                            徒歩時間（分）
                        </label>
                        <input type="number" id="walking_minutes" name="walking_minutes" min="0" max="60"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('walking_minutes') border-red-300 @enderror"
                               value="{{ old('walking_minutes') }}" placeholder="5">
                        @error('walking_minutes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Images -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-images mr-2 text-orange-500"></i>
                会場写真
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="main_image" class="block text-sm font-medium text-gray-700 mb-2">
                        メイン写真
                    </label>
                    <input type="file" id="main_image" name="main_image" accept="image/*"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('main_image') border-red-300 @enderror">
                    @error('main_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">JPG、PNG形式、2MB以下の画像をアップロードしてください</p>
                </div>
                
                <div>
                    <label for="gallery_images" class="block text-sm font-medium text-gray-700 mb-2">
                        追加写真（複数選択可）
                    </label>
                    <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('gallery_images.*') border-red-300 @enderror">
                    @error('gallery_images.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">最大5枚まで選択可能</p>
                </div>
                
                <!-- Preview Areas -->
                <div id="main-image-preview" class="hidden">
                    <h5 class="text-sm font-medium text-gray-700 mb-2">メイン写真プレビュー</h5>
                    <img id="main-preview-img" src="#" alt="メイン写真プレビュー" class="max-w-xs h-48 object-cover rounded-lg border">
                </div>
                
                <div id="gallery-preview" class="hidden">
                    <h5 class="text-sm font-medium text-gray-700 mb-2">追加写真プレビュー</h5>
                    <div id="gallery-preview-container" class="flex flex-wrap gap-4"></div>
                </div>
            </div>
        </div>
        
        <!-- Additional Settings -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-cog mr-2 text-red-500"></i>
                追加設定
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="rental_fee" class="block text-sm font-medium text-gray-700 mb-2">
                        貸出料金（円/時間）
                    </label>
                    <input type="number" id="rental_fee" name="rental_fee" min="0" step="100"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('rental_fee') border-red-300 @enderror"
                           value="{{ old('rental_fee') }}" placeholder="5000">
                    @error('rental_fee')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        会場説明
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('description') border-red-300 @enderror"
                              placeholder="落ち着いた雰囲気の会場で、婚活セミナーに最適です。自然光が入る明るい空間で、リラックスして学習いただけます。">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">
                            アクティブ（予約受付可能）
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                            おすすめ会場として表示
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.venues.index') }}" 
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                キャンセル
            </a>
            <button type="submit" 
                    class="admin-primary-green text-white px-6 py-2 rounded-lg hover:shadow-md transition-all">
                <i class="fas fa-building mr-2"></i>
                会場を登録
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Main image preview
    const mainImageInput = document.getElementById('main_image');
    const mainPreviewArea = document.getElementById('main-image-preview');
    const mainPreviewImg = document.getElementById('main-preview-img');
    
    mainImageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                mainPreviewImg.src = e.target.result;
                mainPreviewArea.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            mainPreviewArea.classList.add('hidden');
        }
    });
    
    // Gallery images preview
    const galleryImagesInput = document.getElementById('gallery_images');
    const galleryPreviewArea = document.getElementById('gallery-preview');
    const galleryPreviewContainer = document.getElementById('gallery-preview-container');
    
    galleryImagesInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        galleryPreviewContainer.innerHTML = '';
        
        if (files.length > 0) {
            if (files.length > 5) {
                alert('最大5枚まで選択できます。');
                e.target.value = '';
                return;
            }
            
            files.forEach(function(file, index) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = `追加写真 ${index + 1}`;
                    img.className = 'w-24 h-24 object-cover rounded-lg border';
                    galleryPreviewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
            
            galleryPreviewArea.classList.remove('hidden');
        } else {
            galleryPreviewArea.classList.add('hidden');
        }
    });
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^\d]/g, '');
        if (value.startsWith('03') || value.startsWith('06')) {
            // Tokyo/Osaka format: 03-1234-5678 or 06-1234-5678
            if (value.length >= 6) {
                value = value.replace(/(\d{2})(\d{4})(\d{4})/, '$1-$2-$3');
            } else if (value.length >= 3) {
                value = value.replace(/(\d{2})(\d{4})/, '$1-$2');
            }
        } else {
            // Other format: 0XX-XXX-XXXX
            if (value.length >= 7) {
                value = value.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
            } else if (value.length >= 4) {
                value = value.replace(/(\d{3})(\d{3})/, '$1-$2');
            }
        }
        e.target.value = value;
    });
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const address = document.getElementById('address').value.trim();
        const capacity = document.getElementById('capacity').value;
        
        if (!name || !address || !capacity) {
            e.preventDefault();
            alert('必須項目を入力してください。');
            return;
        }
        
        if (capacity < 1 || capacity > 1000) {
            e.preventDefault();
            alert('収容人数は1〜1000の範囲で入力してください。');
            return;
        }
    });
});
</script>
@endpush
@endsection