@extends('admin.layouts.app')

@section('title', '新規スケジュール作成')

@section('page-title', '新規スケジュール作成')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-8">
        @csrf
        
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                基本情報
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="seminar_id" class="block text-sm font-medium text-gray-700 mb-2">
                        講座 <span class="text-red-500">*</span>
                    </label>
                    <select id="seminar_id" name="seminar_id" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('seminar_id') border-red-300 @enderror" required>
                        <option value="">講座を選択してください</option>
                        @foreach($seminars as $seminar)
                            <option value="{{ $seminar->id }}" {{ old('seminar_id') == $seminar->id ? 'selected' : '' }}
                                    data-price="{{ $seminar->price }}" data-duration="{{ $seminar->duration_minutes }}" data-max-participants="{{ $seminar->max_participants }}">
                                {{ $seminar->title }} (¥{{ number_format($seminar->price) }} / {{ $seminar->duration_minutes }}分)
                            </option>
                        @endforeach
                    </select>
                    @error('seminar_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="instructor_id" class="block text-sm font-medium text-gray-700 mb-2">
                        講師 <span class="text-red-500">*</span>
                    </label>
                    <select id="instructor_id" name="instructor_id" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('instructor_id') border-red-300 @enderror" required>
                        <option value="">講師を選択してください</option>
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                {{ $instructor->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('instructor_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="venue_id" class="block text-sm font-medium text-gray-700 mb-2">
                        会場 <span class="text-red-500">*</span>
                    </label>
                    <select id="venue_id" name="venue_id" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('venue_id') border-red-300 @enderror" required>
                        <option value="">会場を選択してください</option>
                        @foreach($venues as $venue)
                            <option value="{{ $venue->id }}" {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                                {{ $venue->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('venue_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Schedule Information -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-calendar-alt mr-2 text-purple-500"></i>
                日程設定
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="start_datetime" class="block text-sm font-medium text-gray-700 mb-2">
                        開始日時 <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="start_datetime" name="start_datetime" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('start_datetime') border-red-300 @enderror"
                           value="{{ old('start_datetime') }}" required min="{{ now()->format('Y-m-d\TH:i') }}">
                    @error('start_datetime')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="end_datetime" class="block text-sm font-medium text-gray-700 mb-2">
                        終了日時 <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="end_datetime" name="end_datetime" 
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('end_datetime') border-red-300 @enderror"
                           value="{{ old('end_datetime') }}" required>
                    @error('end_datetime')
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
                    <p class="mt-1 text-sm text-gray-500">講座の基本定員が自動で入力されますが、変更可能です</p>
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        ステータス <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('status') border-red-300 @enderror" required>
                        <option value="scheduled" {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>開催予定</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>キャンセル</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>開催完了</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Additional Settings -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-cog mr-2 text-green-500"></i>
                追加設定
            </h3>
            
            <div class="space-y-6">
                <div>
                    <label for="special_price" class="block text-sm font-medium text-gray-700 mb-2">
                        特別料金（円）
                    </label>
                    <input type="number" id="special_price" name="special_price" min="0" step="100"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('special_price') border-red-300 @enderror"
                           value="{{ old('special_price') }}" placeholder="通常料金と異なる場合のみ入力">
                    @error('special_price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">空白の場合は講座の通常料金が適用されます</p>
                </div>
                
                <div>
                    <label for="special_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        特別なお知らせ
                    </label>
                    <textarea id="special_notes" name="special_notes" rows="3"
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('special_notes') border-red-300 @enderror"
                              placeholder="持ち物、注意事項など...">{{ old('special_notes') }}</textarea>
                    @error('special_notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="is_visible" name="is_visible" value="1" checked
                           class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                    <label for="is_visible" class="ml-2 block text-sm text-gray-900">
                        公開する（予約受付を開始）
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.schedules.index') }}" 
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                キャンセル
            </a>
            <button type="submit" 
                    class="admin-primary-green text-white px-6 py-2 rounded-lg hover:shadow-md transition-all">
                <i class="fas fa-calendar-plus mr-2"></i>
                スケジュールを作成
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const seminarSelect = document.getElementById('seminar_id');
    const maxParticipantsInput = document.getElementById('max_participants');
    const startDatetimeInput = document.getElementById('start_datetime');
    const endDatetimeInput = document.getElementById('end_datetime');
    
    // Auto-fill max participants and calculate end time when seminar is selected
    seminarSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const maxParticipants = selectedOption.dataset.maxParticipants;
            const duration = parseInt(selectedOption.dataset.duration);
            
            // Set max participants
            if (maxParticipants) {
                maxParticipantsInput.value = maxParticipants;
            }
            
            // Auto-calculate end time when start time is set
            if (startDatetimeInput.value && duration) {
                calculateEndTime();
            }
        }
    });
    
    // Auto-calculate end time when start time changes
    startDatetimeInput.addEventListener('change', calculateEndTime);
    
    function calculateEndTime() {
        const selectedOption = seminarSelect.options[seminarSelect.selectedIndex];
        const startTime = new Date(startDatetimeInput.value);
        const duration = selectedOption.dataset.duration;
        
        if (startTime && duration) {
            const endTime = new Date(startTime.getTime() + (parseInt(duration) * 60000));
            const year = endTime.getFullYear();
            const month = String(endTime.getMonth() + 1).padStart(2, '0');
            const day = String(endTime.getDate()).padStart(2, '0');
            const hours = String(endTime.getHours()).padStart(2, '0');
            const minutes = String(endTime.getMinutes()).padStart(2, '0');
            
            endDatetimeInput.value = `${year}-${month}-${day}T${hours}:${minutes}`;
        }
    }
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const startTime = new Date(startDatetimeInput.value);
        const endTime = new Date(endDatetimeInput.value);
        
        if (startTime >= endTime) {
            e.preventDefault();
            alert('終了日時は開始日時より後に設定してください。');
            return;
        }
        
        const now = new Date();
        if (startTime <= now) {
            e.preventDefault();
            alert('開始日時は現在時刻より後に設定してください。');
            return;
        }
    });
});
</script>
@endpush
@endsection