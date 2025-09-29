@extends('layouts.app')

@section('title', '講座予約 | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">講座予約</h1>
            <p class="text-gray-600">以下の講座の予約を承ります</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Schedule Info -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">講座詳細</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">{{ $schedule->seminar->title }}</h3>
                            <p class="text-gray-600 mt-1">{{ $schedule->seminar->description }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $schedule->start_datetime->format('Y年m月d日 (D)') }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ $schedule->start_datetime->format('H:i') }} - {{ $schedule->end_datetime->format('H:i') }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $schedule->venue->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>{{ $schedule->instructor->name }}</span>
                            </div>
                        </div>

                        @if($schedule->venue->address)
                            <div class="pt-4 border-t">
                                <h4 class="font-medium text-gray-900 mb-2">会場住所</h4>
                                <p class="text-gray-600">{{ $schedule->venue->address }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">予約情報入力</h2>

                    <form method="POST" action="{{ route('booking.store', $schedule) }}" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    お名前 <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    メールアドレス <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    電話番号
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="company" class="block text-sm font-medium text-gray-700 mb-2">
                                    ご職業
                                </label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}"
                                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">
                                @error('company')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="special_requests" class="block text-sm font-medium text-gray-700 mb-2">
                                特別なご要望・ご質問
                            </label>
                            <textarea id="special_requests" name="special_requests" rows="4" 
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-pink-500 focus:ring-pink-500">{{ old('special_requests') }}</textarea>
                            @error('special_requests')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t">
                            <a href="{{ route('schedules.index') }}" 
                               class="text-gray-600 hover:text-gray-800 font-medium">
                                ← 日程一覧に戻る
                            </a>
                            <button type="submit" 
                                    class="bg-pink-600 text-white px-8 py-3 rounded-lg hover:bg-pink-700 transition-colors font-medium">
                                予約を確定する
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">料金</h3>
                    <div class="text-3xl font-bold text-pink-600 mb-2">
                        @if($schedule->getPrice() > 0)
                            ¥{{ number_format($schedule->getPrice()) }}
                        @else
                            無料
                        @endif
                    </div>
                    <p class="text-sm text-gray-600">所要時間: {{ $schedule->seminar->duration_minutes }}分</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">空席状況</h3>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600">残り席数</span>
                        <span class="font-medium">{{ $schedule->availableSlots() }}席</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-pink-600 h-2 rounded-full" 
                             style="width: {{ ($schedule->current_bookings / $schedule->max_participants) * 100 }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        {{ $schedule->current_bookings }}/{{ $schedule->max_participants }}名予約済み
                    </p>
                </div>

                @if($schedule->seminar->prerequisites && count($schedule->seminar->prerequisites) > 0)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">事前準備</h3>
                        <ul class="space-y-2">
                            @foreach($schedule->seminar->prerequisites as $prerequisite)
                                <li class="flex items-start">
                                    <svg class="h-4 w-4 mr-2 mt-0.5 text-pink-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span class="text-sm text-gray-600">{{ $prerequisite }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection