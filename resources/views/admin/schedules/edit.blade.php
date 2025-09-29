@extends('admin.layouts.app')@extends('admin.layouts.app')@extends('admin.layouts.app')@extends('admin.layouts.app')@extends('admin.layouts.app')@extends('admin.layouts.app')



@section('title', 'スケジュール編集')



@section('page-title', 'スケジュール編集')@section('title', 'スケジュール編集')



@section('content')

<div class="max-w-4xl">

    <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="space-y-8">@section('page-title', 'スケジュール編集')@section('title', 'スケジュール編集')

        @csrf

        @method('PUT')

        

        <!-- Basic Information -->@section('content')

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

            <h3 class="text-lg font-semibold text-gray-900 mb-4"><div class="max-w-4xl">

                <i class="fas fa-info-circle mr-2 text-blue-500"></i>

                基本情報    <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="space-y-8">@section('page-title', 'スケジュール編集')@section('title', 'スケジュール編集')

            </h3>

                    @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="md:col-span-2">        @method('PUT')

                    <label for="seminar_id" class="block text-sm font-medium text-gray-700 mb-2">

                        講座 <span class="text-red-500">*</span>        

                    </label>

                    <select id="seminar_id" name="seminar_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500" required>        <!-- Basic Information -->@section('content')

                        @foreach($seminars as $seminar)

                            <option value="{{ $seminar->id }}" {{ $schedule->seminar_id == $seminar->id ? 'selected' : '' }}>        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

                                {{ $seminar->title }}

                            </option>            <h3 class="text-lg font-semibold text-gray-900 mb-4"><div class="max-w-4xl">

                        @endforeach

                    </select>                <i class="fas fa-info-circle mr-2 text-blue-500"></i>

                </div>

                                基本情報    <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="space-y-8">@section('content')@section('title', 'スケジュール編集')@section('title', 'スケジュール編集')

                <div>

                    <label for="instructor_id" class="block text-sm font-medium text-gray-700 mb-2">            </h3>

                        講師 <span class="text-red-500">*</span>

                    </label>                    @csrf

                    <select id="instructor_id" name="instructor_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500" required>

                        @foreach($instructors as $instructor)            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <option value="{{ $instructor->id }}" {{ $schedule->instructor_id == $instructor->id ? 'selected' : '' }}>

                                {{ $instructor->name }}                <div class="md:col-span-2">        @method('PUT')<div class="container mx-auto max-w-4xl py-8">

                            </option>

                        @endforeach                    <label for="seminar_id" class="block text-sm font-medium text-gray-700 mb-2">

                    </select>

                </div>                        講座 <span class="text-red-500">*</span>        

                

                <div>                    </label>

                    <label for="venue_id" class="block text-sm font-medium text-gray-700 mb-2">

                        会場 <span class="text-red-500">*</span>                    <select id="seminar_id" name="seminar_id"         <!-- Basic Information -->    <div class="bg-white rounded-lg shadow-lg overflow-hidden">

                    </label>

                    <select id="venue_id" name="venue_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500" required>                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('seminar_id') border-red-300 @enderror" required>

                        @foreach($venues as $venue)

                            <option value="{{ $venue->id }}" {{ $schedule->venue_id == $venue->id ? 'selected' : '' }}>                        @foreach($seminars as $seminar)        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

                                {{ $venue->name }}

                            </option>                            <option value="{{ $seminar->id }}" {{ $schedule->seminar_id == $seminar->id ? 'selected' : '' }}

                        @endforeach

                    </select>                                    data-price="{{ $seminar->price }}" data-duration="{{ $seminar->duration_minutes }}" data-max-participants="{{ $seminar->max_participants }}">            <h3 class="text-lg font-semibold text-gray-900 mb-4">        <!-- ヘッダー -->

                </div>

            </div>                                {{ $seminar->title }} (¥{{ number_format($seminar->price) }} / {{ $seminar->duration_minutes }}分)

        </div>

                            </option>                <i class="fas fa-info-circle mr-2 text-blue-500"></i>

        <!-- Schedule Details -->

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">                        @endforeach

            <h3 class="text-lg font-semibold text-gray-900 mb-4">

                <i class="fas fa-calendar mr-2 text-purple-500"></i>                    </select>                基本情報        <div class="bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-4">@section('content')@section('content')

                スケジュール詳細

            </h3>                    @error('seminar_id')

            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>            </h3>

                <div>

                    <label for="start_datetime" class="block text-sm font-medium text-gray-700 mb-2">                    @enderror

                        開始日時 <span class="text-red-500">*</span>

                    </label>                </div>                        <h1 class="text-2xl font-bold">スケジュール編集</h1>

                    <input type="datetime-local" id="start_datetime" name="start_datetime" 

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"                 

                           value="{{ old('start_datetime', $schedule->start_datetime->format('Y-m-d\TH:i')) }}" required>

                </div>                <div>            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                

                <div>                    <label for="instructor_id" class="block text-sm font-medium text-gray-700 mb-2">

                    <label for="end_datetime" class="block text-sm font-medium text-gray-700 mb-2">

                        終了日時 <span class="text-red-500">*</span>                        講師 <span class="text-red-500">*</span>                <div class="md:col-span-2">            <p class="text-red-100 mt-1">スケジュール情報を編集してください</p><div class="container mx-auto max-w-3xl py-8"><div class="container mx-auto max-w-3xl py-8">

                    </label>

                    <input type="datetime-local" id="end_datetime" name="end_datetime"                     </label>

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500" 

                           value="{{ old('end_datetime', $schedule->end_datetime->format('Y-m-d\TH:i')) }}" required>                    <select id="instructor_id" name="instructor_id"                     <label for="seminar_id" class="block text-sm font-medium text-gray-700 mb-2">

                </div>

                                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('instructor_id') border-red-300 @enderror" required>

                <div>

                    <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">                        @foreach($instructors as $instructor)                        講座 <span class="text-red-500">*</span>        </div>

                        定員 <span class="text-red-500">*</span>

                    </label>                            <option value="{{ $instructor->id }}" {{ $schedule->instructor_id == $instructor->id ? 'selected' : '' }}>

                    <input type="number" id="max_participants" name="max_participants" 

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"                                 {{ $instructor->name }}                    </label>

                           min="1" max="100" value="{{ old('max_participants', $schedule->max_participants) }}" required>

                </div>                            </option>

                

                <div>                        @endforeach                    <select id="seminar_id" name="seminar_id"     <div class="bg-white rounded-lg shadow-lg p-8">    <div class="bg-white rounded-lg shadow-lg p-8">

                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">

                        ステータス <span class="text-red-500">*</span>                    </select>

                    </label>

                    <select id="status" name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500" required>                    @error('instructor_id')                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('seminar_id') border-red-300 @enderror" required>

                        <option value="scheduled" {{ $schedule->status == 'scheduled' ? 'selected' : '' }}>開催予定</option>

                        <option value="cancelled" {{ $schedule->status == 'cancelled' ? 'selected' : '' }}>キャンセル</option>                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>

                        <option value="completed" {{ $schedule->status == 'completed' ? 'selected' : '' }}>終了</option>

                    </select>                    @enderror                        @foreach($seminars as $seminar)        <!-- フォーム -->

                </div>

            </div>                </div>

        </div>

                                            <option value="{{ $seminar->id }}" {{ $schedule->seminar_id == $seminar->id ? 'selected' : '' }}

        <!-- Additional Options -->

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">                <div>

            <h3 class="text-lg font-semibold text-gray-900 mb-4">

                <i class="fas fa-cog mr-2 text-orange-500"></i>                    <label for="venue_id" class="block text-sm font-medium text-gray-700 mb-2">                                    data-price="{{ $seminar->price }}" data-duration="{{ $seminar->duration_minutes }}" data-max-participants="{{ $seminar->max_participants }}">        <div class="p-6">        <div class="mb-8">        <div class="mb-8">

                追加オプション

            </h3>                        会場 <span class="text-red-500">*</span>

            

            <div class="space-y-6">                    </label>                                {{ $seminar->title }} (¥{{ number_format($seminar->price) }} / {{ $seminar->duration_minutes }}分)

                <div>

                    <label for="special_price" class="block text-sm font-medium text-gray-700 mb-2">                    <select id="venue_id" name="venue_id" 

                        特別価格（円）

                    </label>                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('venue_id') border-red-300 @enderror" required>                            </option>            <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">

                    <input type="number" id="special_price" name="special_price" 

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"                         @foreach($venues as $venue)

                           min="0" value="{{ old('special_price', $schedule->special_price) }}" placeholder="通常価格を使用する場合は空白">

                    <p class="mt-1 text-sm text-gray-500">空白の場合は講座の通常価格が適用されます</p>                            <option value="{{ $venue->id }}" {{ $schedule->venue_id == $venue->id ? 'selected' : '' }}>                        @endforeach

                </div>

                                                {{ $venue->name }}

                <div>

                    <label for="special_notes" class="block text-sm font-medium text-gray-700 mb-2">                            </option>                    </select>                @csrf            <h1 class="text-3xl font-bold text-gray-800">スケジュール編集</h1>            <h1 class="text-3xl font-bold text-gray-800">スケジュール編集</h1>

                        特記事項

                    </label>                        @endforeach

                    <textarea id="special_notes" name="special_notes" rows="4" 

                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"                     </select>                    @error('seminar_id')

                              placeholder="特別な注意事項やメモがあれば入力してください">{{ old('special_notes', $schedule->special_notes) }}</textarea>

                </div>                    @error('venue_id')

                

                <div class="flex items-center">                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                @method('PUT')

                    <input type="checkbox" id="is_visible" name="is_visible" 

                           class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"                     @enderror

                           {{ $schedule->is_visible ? 'checked' : '' }}>

                    <label for="is_visible" class="ml-2 block text-sm text-gray-700">                </div>                    @enderror

                        一般ユーザーに表示する

                    </label>            </div>

                </div>

                <p class="text-sm text-gray-500">チェックを外すと管理画面でのみ確認できます</p>        </div>                </div>                            <p class="text-gray-600 mt-2">スケジュール情報を編集してください</p>            <p class="text-gray-600 mt-2">スケジュール情報を編集してください</p>

            </div>

        </div>



        <!-- Action Buttons -->        <!-- Schedule Details -->                

        <div class="flex justify-between items-center">

            <a href="{{ route('admin.schedules.index') }}"         <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

               class="inline-flex items-center px-4 py-2 bg-gray-500 text-white font-medium rounded-md hover:bg-gray-600 transition duration-150 ease-in-out">

                <i class="fas fa-arrow-left mr-2"></i>            <h3 class="text-lg font-semibold text-gray-900 mb-4">                <div>                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                一覧に戻る

            </a>                <i class="fas fa-calendar mr-2 text-purple-500"></i>

            

            <div class="flex space-x-3">                スケジュール詳細                    <label for="instructor_id" class="block text-sm font-medium text-gray-700 mb-2">

                <a href="{{ route('admin.schedules.show', $schedule) }}" 

                   class="inline-flex items-center px-4 py-2 bg-blue-500 text-white font-medium rounded-md hover:bg-blue-600 transition duration-150 ease-in-out">            </h3>

                    <i class="fas fa-eye mr-2"></i>

                    詳細を見る                                    講師 <span class="text-red-500">*</span>                    <!-- 左列 -->        </div>        </div>

                </a>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <button type="submit" 

                        class="inline-flex items-center px-6 py-2 bg-green-600 text-white font-medium rounded-md hover:bg-green-700 transition duration-150 ease-in-out">                <div>                    </label>

                    <i class="fas fa-save mr-2"></i>

                    更新する                    <label for="start_datetime" class="block text-sm font-medium text-gray-700 mb-2">

                </button>

            </div>                        開始日時 <span class="text-red-500">*</span>                    <select id="instructor_id" name="instructor_id"                     <div class="space-y-6">

        </div>

    </form>                    </label>

</div>

@endsection                    <input type="datetime-local" id="start_datetime" name="start_datetime"                             class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('instructor_id') border-red-300 @enderror" required>

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('start_datetime') border-red-300 @enderror" 

                           value="{{ old('start_datetime', $schedule->start_datetime->format('Y-m-d\TH:i')) }}" required>                        @foreach($instructors as $instructor)                        <!-- 講座選択 -->                <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST" class="space-y-6">'admin.layouts.app')

                    @error('start_datetime')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                            <option value="{{ $instructor->id }}" {{ $schedule->instructor_id == $instructor->id ? 'selected' : '' }}>

                    @enderror

                </div>                                {{ $instructor->name }}                        <div>

                

                <div>                            </option>

                    <label for="end_datetime" class="block text-sm font-medium text-gray-700 mb-2">

                        終了日時 <span class="text-red-500">*</span>                        @endforeach                            <label class="block text-sm font-semibold text-gray-700 mb-2">        <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST" class="space-y-6">

                    </label>

                    <input type="datetime-local" id="end_datetime" name="end_datetime"                     </select>

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('end_datetime') border-red-300 @enderror" 

                           value="{{ old('end_datetime', $schedule->end_datetime->format('Y-m-d\TH:i')) }}" required>                    @error('instructor_id')                                講座 <span class="text-red-500">*</span>

                    @error('end_datetime')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>

                    @enderror

                </div>                    @enderror                            </label>            @csrf@section('title', 'スケジュール編集')

                

                <div>                </div>

                    <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">

                        定員 <span class="text-red-500">*</span>                                            <select name="seminar_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">

                    </label>

                    <input type="number" id="max_participants" name="max_participants"                 <div>

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('max_participants') border-red-300 @enderror" 

                           min="1" max="100" value="{{ old('max_participants', $schedule->max_participants) }}" required>                    <label for="venue_id" class="block text-sm font-medium text-gray-700 mb-2">                                @foreach($seminars as $seminar)            @method('PUT')

                    @error('max_participants')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                        会場 <span class="text-red-500">*</span>

                    @enderror

                </div>                    </label>                                    <option value="{{ $seminar->id }}" {{ $schedule->seminar_id == $seminar->id ? 'selected' : '' }}>

                

                <div>                    <select id="venue_id" name="venue_id" 

                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">

                        ステータス <span class="text-red-500">*</span>                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('venue_id') border-red-300 @enderror" required>                                        {{ $seminar->title }}            @section('content')

                    </label>

                    <select id="status" name="status"                         @foreach($venues as $venue)

                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('status') border-red-300 @enderror" required>

                        <option value="scheduled" {{ $schedule->status == 'scheduled' ? 'selected' : '' }}>開催予定</option>                            <option value="{{ $venue->id }}" {{ $schedule->venue_id == $venue->id ? 'selected' : '' }}>                                    </option>

                        <option value="cancelled" {{ $schedule->status == 'cancelled' ? 'selected' : '' }}>キャンセル</option>

                        <option value="completed" {{ $schedule->status == 'completed' ? 'selected' : '' }}>終了</option>                                {{ $venue->name }}

                    </select>

                    @error('status')                            </option>                                @endforeach            <!-- 講座選択 --><div class="container mx-auto max-w-2xl py-8">

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>

                    @enderror                        @endforeach

                </div>

            </div>                    </select>                            </select>

        </div>

                    @error('venue_id')

        <!-- Additional Options -->

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                        </div>            <div class="mb-6">    <div class="bg-white rounded-lg shadow-md p-6">

            <h3 class="text-lg font-semibold text-gray-900 mb-4">

                <i class="fas fa-cog mr-2 text-orange-500"></i>                    @enderror

                追加オプション

            </h3>                </div>

            

            <div class="space-y-6">            </div>

                <div>

                    <label for="special_price" class="block text-sm font-medium text-gray-700 mb-2">        </div>                        <!-- 講師選択 -->                <label class="block text-sm font-medium text-gray-700 mb-2">講座 <span class="text-red-500">*</span></label>        <h1 class="text-2xl font-bold mb-6 text-gray-800">スケジュール編集</h1>

                        特別価格（円）

                    </label>

                    <input type="number" id="special_price" name="special_price" 

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('special_price') border-red-300 @enderror"         <!-- Schedule Details -->                        <div>

                           min="0" value="{{ old('special_price', $schedule->special_price) }}" placeholder="通常価格を使用する場合は空白">

                    <p class="mt-1 text-sm text-gray-500">空白の場合は講座の通常価格が適用されます</p>        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

                    @error('special_price')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>            <h3 class="text-lg font-semibold text-gray-900 mb-4">                            <label class="block text-sm font-semibold text-gray-700 mb-2">                <select name="seminar_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">    <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">

                    @enderror

                </div>                <i class="fas fa-calendar mr-2 text-purple-500"></i>

                

                <div>                スケジュール詳細                                講師 <span class="text-red-500">*</span>

                    <label for="special_notes" class="block text-sm font-medium text-gray-700 mb-2">

                        特記事項            </h3>

                    </label>

                    <textarea id="special_notes" name="special_notes" rows="4"                                         </label>                    @foreach($seminars as $seminar)        @csrf

                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('special_notes') border-red-300 @enderror" 

                              placeholder="特別な注意事項やメモがあれば入力してください">{{ old('special_notes', $schedule->special_notes) }}</textarea>            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    @error('special_notes')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                <div>                            <select name="instructor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">

                    @enderror

                </div>                    <label for="start_datetime" class="block text-sm font-medium text-gray-700 mb-2">

                

                <div class="flex items-center">                        開始日時 <span class="text-red-500">*</span>                                @foreach($instructors as $instructor)                        <option value="{{ $seminar->id }}" @if($schedule->seminar_id == $seminar->id) selected @endif>{{ $seminar->title }}</option>        @method('PUT')

                    <input type="checkbox" id="is_visible" name="is_visible" 

                           class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"                     </label>

                           {{ $schedule->is_visible ? 'checked' : '' }}>

                    <label for="is_visible" class="ml-2 block text-sm text-gray-700">                    <input type="datetime-local" id="start_datetime" name="start_datetime"                                     <option value="{{ $instructor->id }}" {{ $schedule->instructor_id == $instructor->id ? 'selected' : '' }}>

                        一般ユーザーに表示する

                    </label>                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('start_datetime') border-red-300 @enderror" 

                </div>

                <p class="text-sm text-gray-500">チェックを外すと管理画面でのみ確認できます</p>                           value="{{ old('start_datetime', $schedule->start_datetime->format('Y-m-d\TH:i')) }}" required>                                        {{ $instructor->name }}                    @endforeach        <!-- 講座選択 -->

            </div>

        </div>                    @error('start_datetime')



        <!-- Action Buttons -->                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                                    </option>

        <div class="flex justify-between items-center">

            <a href="{{ route('admin.schedules.index') }}"                     @enderror

               class="inline-flex items-center px-4 py-2 bg-gray-500 text-white font-medium rounded-md hover:bg-gray-600 transition duration-150 ease-in-out">

                <i class="fas fa-arrow-left mr-2"></i>                </div>                                @endforeach                </select>        <div class="mb-6">

                一覧に戻る

            </a>                

            

            <div class="flex space-x-3">                <div>                            </select>

                <a href="{{ route('admin.schedules.show', $schedule) }}" 

                   class="inline-flex items-center px-4 py-2 bg-blue-500 text-white font-medium rounded-md hover:bg-blue-600 transition duration-150 ease-in-out">                    <label for="end_datetime" class="block text-sm font-medium text-gray-700 mb-2">

                    <i class="fas fa-eye mr-2"></i>

                    詳細を見る                        終了日時 <span class="text-red-500">*</span>                        </div>            </div>            <label class="block text-sm font-medium text-gray-700 mb-2">講座 <span class="text-red-500">*</span></label>

                </a>

                                    </label>

                <button type="submit" 

                        class="inline-flex items-center px-6 py-2 bg-green-600 text-white font-medium rounded-md hover:bg-green-700 transition duration-150 ease-in-out">                    <input type="datetime-local" id="end_datetime" name="end_datetime" 

                    <i class="fas fa-save mr-2"></i>

                    更新する                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('end_datetime') border-red-300 @enderror" 

                </button>

            </div>                           value="{{ old('end_datetime', $schedule->end_datetime->format('Y-m-d\TH:i')) }}" required>                        <!-- 会場選択 -->                        <select name="seminar_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">

        </div>

    </form>                    @error('end_datetime')

</div>

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                        <div>

@push('scripts')

<script>                    @enderror

document.addEventListener('DOMContentLoaded', function() {

    // Auto-fill functionality for seminar selection                </div>                            <label class="block text-sm font-semibold text-gray-700 mb-2">            <!-- 講師選択 -->                @foreach($seminars as $seminar)

    const seminarSelect = document.getElementById('seminar_id');

    const maxParticipantsInput = document.getElementById('max_participants');                

    

    seminarSelect.addEventListener('change', function() {                <div>                                会場 <span class="text-red-500">*</span>

        const selectedOption = this.options[this.selectedIndex];

        const maxParticipants = selectedOption.getAttribute('data-max-participants');                    <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-2">

        

        if (maxParticipants) {                        定員 <span class="text-red-500">*</span>                            </label>            <div class="mb-6">                    <option value="{{ $seminar->id }}" @if($schedule->seminar_id == $seminar->id) selected @endif>{{ $seminar->title }}</option>

            maxParticipantsInput.value = maxParticipants;

        }                    </label>

    });

                    <input type="number" id="max_participants" name="max_participants"                             <select name="venue_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">

    // Form submission handling

    const form = document.querySelector('form');                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('max_participants') border-red-300 @enderror" 

    const submitBtn = form.querySelector('button[type="submit"]');

                               min="1" max="100" value="{{ old('max_participants', $schedule->max_participants) }}" required>                                @foreach($venues as $venue)                <label class="block text-sm font-medium text-gray-700 mb-2">講師 <span class="text-red-500">*</span></label>                @endforeach

    form.addEventListener('submit', function(e) {

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>更新中...';                    @error('max_participants')

        submitBtn.disabled = true;

    });                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                                    <option value="{{ $venue->id }}" {{ $schedule->venue_id == $venue->id ? 'selected' : '' }}>



    // Date validation                    @enderror

    const startDatetimeInput = document.getElementById('start_datetime');

    const endDatetimeInput = document.getElementById('end_datetime');                </div>                                        {{ $venue->name }}                <select name="instructor_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">            </select>

    

    startDatetimeInput.addEventListener('change', function() {                

        endDatetimeInput.min = this.value;

        if (endDatetimeInput.value && endDatetimeInput.value <= this.value) {                <div>                                    </option>

            // Add 1 hour to start time as default end time

            const startDate = new Date(this.value);                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">

            startDate.setHours(startDate.getHours() + 1);

            endDatetimeInput.value = startDate.toISOString().slice(0, 16);                        ステータス <span class="text-red-500">*</span>                                @endforeach                    @foreach($instructors as $instructor)        </div>

        }

    });                    </label>

});

</script>                    <select id="status" name="status"                             </select>

@endpush

@endsection                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('status') border-red-300 @enderror" required>

                        <option value="scheduled" {{ $schedule->status == 'scheduled' ? 'selected' : '' }}>開催予定</option>                        </div>                        <option value="{{ $instructor->id }}" @if($schedule->instructor_id == $instructor->id) selected @endif>{{ $instructor->name }}</option>        <!-- 講師選択 -->

                        <option value="cancelled" {{ $schedule->status == 'cancelled' ? 'selected' : '' }}>キャンセル</option>

                        <option value="completed" {{ $schedule->status == 'completed' ? 'selected' : '' }}>終了</option>

                    </select>

                    @error('status')                        <!-- 定員 -->                    @endforeach        <div class="mb-6">

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>

                    @enderror                        <div>

                </div>

            </div>                            <label class="block text-sm font-semibold text-gray-700 mb-2">                </select>            <label class="block text-sm font-medium text-gray-700 mb-2">講師 <span class="text-red-500">*</span></label>

        </div>

                                定員 <span class="text-red-500">*</span>

        <!-- Additional Options -->

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">                            </label>            </div>            <select name="instructor_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">

            <h3 class="text-lg font-semibold text-gray-900 mb-4">

                <i class="fas fa-cog mr-2 text-orange-500"></i>                            <input type="number" name="max_participants" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 

                追加オプション

            </h3>                                   min="1" max="100" value="{{ old('max_participants', $schedule->max_participants) }}">                            @foreach($instructors as $instructor)

            

            <div class="space-y-6">                        </div>

                <div>

                    <label for="special_price" class="block text-sm font-medium text-gray-700 mb-2">                    </div>            <!-- 会場選択 -->                    <option value="{{ $instructor->id }}" @if($schedule->instructor_id == $instructor->id) selected @endif>{{ $instructor->name }}</option>

                        特別価格（円）

                    </label>

                    <input type="number" id="special_price" name="special_price" 

                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('special_price') border-red-300 @enderror"                     <!-- 右列 -->            <div class="mb-6">                @endforeach

                           min="0" value="{{ old('special_price', $schedule->special_price) }}" placeholder="通常価格を使用する場合は空白">

                    <p class="mt-1 text-sm text-gray-500">空白の場合は講座の通常価格が適用されます</p>                    <div class="space-y-6">

                    @error('special_price')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                        <!-- 開始日時 -->                <label class="block text-sm font-medium text-gray-700 mb-2">会場 <span class="text-red-500">*</span></label>            </select>

                    @enderror

                </div>                        <div>

                

                <div>                            <label class="block text-sm font-semibold text-gray-700 mb-2">                <select name="venue_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">        </div>

                    <label for="special_notes" class="block text-sm font-medium text-gray-700 mb-2">

                        特記事項                                開始日時 <span class="text-red-500">*</span>

                    </label>

                    <textarea id="special_notes" name="special_notes" rows="4"                             </label>                    @foreach($venues as $venue)        <!-- 会場選択 -->

                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 @error('special_notes') border-red-300 @enderror" 

                              placeholder="特別な注意事項やメモがあれば入力してください">{{ old('special_notes', $schedule->special_notes) }}</textarea>                            <input type="datetime-local" name="start_datetime" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 

                    @error('special_notes')

                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>                                   value="{{ old('start_datetime', $schedule->start_datetime->format('Y-m-d\TH:i')) }}">                        <option value="{{ $venue->id }}" @if($schedule->venue_id == $venue->id) selected @endif>{{ $venue->name }}</option>        <div class="mb-6">

                    @enderror

                </div>                        </div>

                

                <div class="flex items-center">                    @endforeach            <label class="block text-sm font-medium text-gray-700 mb-2">会場 <span class="text-red-500">*</span></label>

                    <input type="checkbox" id="is_visible" name="is_visible" 

                           class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"                         <!-- 終了日時 -->

                           {{ $schedule->is_visible ? 'checked' : '' }}>

                    <label for="is_visible" class="ml-2 block text-sm text-gray-700">                        <div>                </select>            <select name="venue_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">

                        一般ユーザーに表示する

                    </label>                            <label class="block text-sm font-semibold text-gray-700 mb-2">

                </div>

                <p class="text-sm text-gray-500">チェックを外すと管理画面でのみ確認できます</p>                                終了日時 <span class="text-red-500">*</span>            </div>                @foreach($venues as $venue)

            </div>

        </div>                            </label>



        <!-- Action Buttons -->                            <input type="datetime-local" name="end_datetime" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"                                 <option value="{{ $venue->id }}" @if($schedule->venue_id == $venue->id) selected @endif>{{ $venue->name }}</option>

        <div class="flex justify-between items-center">

            <a href="{{ route('admin.schedules.index') }}"                                    value="{{ old('end_datetime', $schedule->end_datetime->format('Y-m-d\TH:i')) }}">

               class="inline-flex items-center px-4 py-2 bg-gray-500 text-white font-medium rounded-md hover:bg-gray-600 transition duration-150 ease-in-out">

                <i class="fas fa-arrow-left mr-2"></i>                        </div>            <!-- 日時 -->                @endforeach

                一覧に戻る

            </a>

            

            <div class="flex space-x-3">                        <!-- 特別価格 -->            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">            </select>

                <a href="{{ route('admin.schedules.show', $schedule) }}" 

                   class="inline-flex items-center px-4 py-2 bg-blue-500 text-white font-medium rounded-md hover:bg-blue-600 transition duration-150 ease-in-out">                        <div>

                    <i class="fas fa-eye mr-2"></i>

                    詳細を見る                            <label class="block text-sm font-semibold text-gray-700 mb-2">                <div>        </div>

                </a>

                                                特別価格（円）

                <button type="submit" 

                        class="inline-flex items-center px-6 py-2 admin-primary-green text-white font-medium rounded-md hover:admin-primary-green transition duration-150 ease-in-out">                            </label>                    <label class="block text-sm font-medium text-gray-700 mb-2">開始日時 <span class="text-red-500">*</span></label>        <!-- 日時 -->

                    <i class="fas fa-save mr-2"></i>

                    更新する                            <input type="number" name="special_price" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 

                </button>

            </div>                                   min="0" value="{{ old('special_price', $schedule->special_price) }}" placeholder="通常価格を使用する場合は空白">                    <input type="datetime-local" name="start_datetime" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" value="{{ old('start_datetime', $schedule->start_datetime->format('Y-m-d\TH:i')) }}">        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        </div>

    </form>                            <p class="text-xs text-gray-500 mt-1">空白の場合は講座の通常価格が適用されます</p>

</div>

                        </div>                </div>            <div>

<script>

document.addEventListener('DOMContentLoaded', function() {

    // Auto-fill functionality for seminar selection

    const seminarSelect = document.getElementById('seminar_id');                        <!-- ステータス -->                <div>                <label class="block text-sm font-medium text-gray-700 mb-2">開始日時 <span class="text-red-500">*</span></label>

    const maxParticipantsInput = document.getElementById('max_participants');

                            <div>

    seminarSelect.addEventListener('change', function() {

        const selectedOption = this.options[this.selectedIndex];                            <label class="block text-sm font-semibold text-gray-700 mb-2">                    <label class="block text-sm font-medium text-gray-700 mb-2">終了日時 <span class="text-red-500">*</span></label>                <input type="datetime-local" name="start_datetime" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" value="{{ old('start_datetime', $schedule->start_datetime->format('Y-m-d\TH:i')) }}">

        const maxParticipants = selectedOption.getAttribute('data-max-participants');

                                        ステータス <span class="text-red-500">*</span>

        if (maxParticipants) {

            maxParticipantsInput.value = maxParticipants;                            </label>                    <input type="datetime-local" name="end_datetime" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" value="{{ old('end_datetime', $schedule->end_datetime->format('Y-m-d\TH:i')) }}">            </div>

        }

    });                            <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">



    // Form submission handling                                <option value="scheduled" {{ $schedule->status == 'scheduled' ? 'selected' : '' }}>開催予定</option>                </div>            <div>

    const form = document.querySelector('form');

    const submitBtn = form.querySelector('button[type="submit"]');                                <option value="cancelled" {{ $schedule->status == 'cancelled' ? 'selected' : '' }}>キャンセル</option>

    

    form.addEventListener('submit', function(e) {                                <option value="completed" {{ $schedule->status == 'completed' ? 'selected' : '' }}>終了</option>            </div>                <label class="block text-sm font-medium text-gray-700 mb-2">終了日時 <span class="text-red-500">*</span></label>

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>更新中...';

        submitBtn.disabled = true;                            </select>

    });

                        </div>                            <input type="datetime-local" name="end_datetime" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" value="{{ old('end_datetime', $schedule->end_datetime->format('Y-m-d\TH:i')) }}">

    // Date validation

    const startDatetimeInput = document.getElementById('start_datetime');                    </div>

    const endDatetimeInput = document.getElementById('end_datetime');

                    </div>            <!-- 定員 -->            </div>

    startDatetimeInput.addEventListener('change', function() {

        endDatetimeInput.min = this.value;

        if (endDatetimeInput.value && endDatetimeInput.value <= this.value) {

            // Add 1 hour to start time as default end time                <!-- 特記事項 -->            <div class="mb-6">        </div>

            const startDate = new Date(this.value);

            startDate.setHours(startDate.getHours() + 1);                <div class="mt-6">

            endDatetimeInput.value = startDate.toISOString().slice(0, 16);

        }                    <label class="block text-sm font-semibold text-gray-700 mb-2">特記事項</label>                <label class="block text-sm font-medium text-gray-700 mb-2">定員 <span class="text-red-500">*</span></label>        <!-- 定員 -->

    });

});                    <textarea name="special_notes" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 

</script>

@endsection                              placeholder="特別な注意事項やメモがあれば入力してください">{{ old('special_notes', $schedule->special_notes) }}</textarea>                <input type="number" name="max_participants" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" min="1" max="100" value="{{ old('max_participants', $schedule->max_participants) }}">        <div class="mb-6">

                </div>

            </div>            <label class="block text-sm font-medium text-gray-700 mb-2">定員 <span class="text-red-500">*</span></label>

                <!-- 表示設定 -->

                <div class="mt-6">                        <input type="number" name="max_participants" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" min="1" max="100" value="{{ old('max_participants', $schedule->max_participants) }}">

                    <div class="flex items-center p-4 bg-gray-50 rounded-lg border">

                        <input type="checkbox" name="is_visible" id="is_visible" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded mr-3"             <!-- 特別価格 -->        </div>

                               {{ $schedule->is_visible ? 'checked' : '' }}>

                        <label for="is_visible" class="text-sm font-medium text-gray-700">            <div class="mb-6">        <!-- 特別価格 -->

                            一般ユーザーに表示する

                        </label>                <label class="block text-sm font-medium text-gray-700 mb-2">特別価格（円）</label>        <div class="mb-6">

                    </div>

                    <p class="text-xs text-gray-500 mt-1">チェックを外すと管理画面でのみ確認できます</p>                <input type="number" name="special_price" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" min="0" value="{{ old('special_price', $schedule->special_price) }}" placeholder="通常価格を使用する場合は空白">            <label class="block text-sm font-medium text-gray-700 mb-2">特別価格（円）</label>

                </div>

                <p class="text-sm text-gray-500 mt-1">空白の場合は講座の通常価格が適用されます</p>            <input type="number" name="special_price" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" min="0" value="{{ old('special_price', $schedule->special_price) }}" placeholder="通常価格を使用する場合は空白">

                <!-- アクションボタン -->

                <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">            </div>            <p class="text-sm text-gray-500 mt-1">空白の場合は講座の通常価格が適用されます</p>

                    <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 transition-colors">

                        <i class="fas fa-arrow-left mr-2"></i>                    </div>

                        一覧に戻る

                    </a>            <!-- 特記事項 -->        <!-- 特記事項 -->

                    <button type="submit" class="inline-flex items-center px-8 py-3 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors shadow-lg">

                        <i class="fas fa-save mr-2"></i>            <div class="mb-6">        <div class="mb-6">

                        更新する

                    </button>                <label class="block text-sm font-medium text-gray-700 mb-2">特記事項</label>            <label class="block text-sm font-medium text-gray-700 mb-2">特記事項</label>

                </div>

            </form>                <textarea name="special_notes" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" rows="3" placeholder="特別な注意事項やメモがあれば入力してください">{{ old('special_notes', $schedule->special_notes) }}</textarea>            <textarea name="special_notes" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary" rows="3" placeholder="特別な注意事項やメモがあれば入力してください">{{ old('special_notes', $schedule->special_notes) }}</textarea>

        </div>

    </div>            </div>        </div>

</div>

                    <!-- ステータス -->

<script>

document.addEventListener('DOMContentLoaded', function() {            <!-- ステータス -->        <div class="mb-6">

    // フォーム送信時の処理

    const form = document.querySelector('form');            <div class="mb-6">            <label class="block text-sm font-medium text-gray-700 mb-2">ステータス <span class="text-red-500">*</span></label>

    const submitBtn = form.querySelector('button[type="submit"]');

                    <label class="block text-sm font-medium text-gray-700 mb-2">ステータス <span class="text-red-500">*</span></label>            <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">

    form.addEventListener('submit', function(e) {

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>更新中...';                <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-konkatsu-primary focus:border-konkatsu-primary">                <option value="scheduled" @if($schedule->status == 'scheduled') selected @endif>開催予定</option>

        submitBtn.disabled = true;

    });                    <option value="scheduled" @if($schedule->status == 'scheduled') selected @endif>開催予定</option>                <option value="cancelled" @if($schedule->status == 'cancelled') selected @endif>キャンセル</option>

});

</script>                    <option value="cancelled" @if($schedule->status == 'cancelled') selected @endif>キャンセル</option>                <option value="completed" @if($schedule->status == 'completed') selected @endif>終了</option>

@endsection
                    <option value="completed" @if($schedule->status == 'completed') selected @endif>終了</option>            </select>

                </select>        </div>

            </div>        <!-- 表示設定 -->

                    <div class="mb-6">

            <!-- 表示設定 -->            <label class="flex items-center p-4 bg-gray-50 rounded-md">

            <div class="mb-8">                <input type="checkbox" name="is_visible" class="h-4 w-4 text-konkatsu-primary focus:ring-konkatsu-primary border-gray-300 rounded mr-3" @if($schedule->is_visible) checked @endif>

                <label class="flex items-center p-4 bg-gray-50 rounded-md">                <span class="text-sm font-medium text-gray-700">一般ユーザーに表示する</span>

                    <input type="checkbox" name="is_visible" class="h-4 w-4 text-konkatsu-primary focus:ring-konkatsu-primary border-gray-300 rounded mr-3" @if($schedule->is_visible) checked @endif>            </label>

                    <span class="text-sm font-medium text-gray-700">一般ユーザーに表示する</span>            <p class="text-sm text-gray-500 mt-1">チェックを外すと管理画面でのみ確認できます</p>

                </label>        </div>

                <p class="text-sm text-gray-500 mt-1">チェックを外すと管理画面でのみ確認できます</p>            <!-- アクションボタン -->

            </div>            <div class="flex justify-between items-center pt-8 border-t-2 border-gray-100">

                            <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 transition-all duration-200 shadow-md">

            <!-- アクションボタン -->                    <i class="fas fa-arrow-left mr-2"></i>

            <div class="flex justify-between items-center pt-8 border-t-2 border-gray-100">                    一覧に戻る

                <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 transition-all duration-200 shadow-md">                </a>

                    <i class="fas fa-arrow-left mr-2"></i>                <button type="submit" class="inline-flex items-center px-8 py-3 text-white font-bold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">

                    一覧に戻る                    <i class="fas fa-save mr-2"></i>

                </a>                    更新する

                <button type="submit" class="inline-flex items-center px-8 py-3 text-white font-bold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">                </button>

                    <i class="fas fa-save mr-2"></i>            </div>

                    更新する        </form>

                </button>    </div>

            </div></div>

        </form>

    </div>@push('scripts')

</div><script>

    // フォーム送信時の処理

@push('scripts')    document.querySelector('form').addEventListener('submit', function(e) {

<script>        const submitBtn = e.target.querySelector('button[type="submit"]');

    // フォーム送信時の処理        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>更新中...';

    document.querySelector('form').addEventListener('submit', function(e) {        submitBtn.disabled = true;

        const submitBtn = e.target.querySelector('button[type="submit"]');    });

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>更新中...';</script>

        submitBtn.disabled = true;@endpush

    });@endsection

</script>
@endpush
@endsection