@extends('layouts.app')

@section('title', '予約完了 | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">予約が完了しました！</h1>
            <p class="text-gray-600">確認メールをお送りしましたので、ご確認ください。</p>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-pink-50 px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-900">予約詳細</h2>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-medium text-gray-900 mb-4">予約情報</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-600">予約番号</span>
                                <p class="font-medium text-lg">{{ $booking->booking_number }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">お名前</span>
                                <p class="font-medium">{{ $booking->name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">メールアドレス</span>
                                <p class="font-medium">{{ $booking->email }}</p>
                            </div>
                            @if($booking->phone)
                                <div>
                                    <span class="text-sm text-gray-600">電話番号</span>
                                    <p class="font-medium">{{ $booking->phone }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="font-medium text-gray-900 mb-4">講座詳細</h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-600">講座名</span>
                                <p class="font-medium">{{ $booking->schedule->seminar->title }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">開催日時</span>
                                <p class="font-medium">
                                    {{ $booking->schedule->start_datetime->format('Y年m月d日 (D) H:i') }} - 
                                    {{ $booking->schedule->end_datetime->format('H:i') }}
                                </p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">会場</span>
                                <p class="font-medium">{{ $booking->schedule->venue->name }}</p>
                                @if($booking->schedule->venue->address)
                                    <p class="text-sm text-gray-600">{{ $booking->schedule->venue->address }}</p>
                                @endif
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">講師</span>
                                <p class="font-medium">{{ $booking->schedule->instructor->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($booking->special_requests)
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="font-medium text-gray-900 mb-2">特別なご要望</h3>
                        <p class="text-gray-600">{{ $booking->special_requests }}</p>
                    </div>
                @endif

                <div class="mt-8 pt-6 border-t bg-gray-50 -mx-6 px-6 py-6">
                    <h3 class="font-medium text-gray-900 mb-4">当日のご案内</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-medium text-gray-800 mb-2">持参品</h4>
                            <ul class="space-y-1">
                                <li class="text-sm text-gray-600">• 筆記用具</li>
                                @if($booking->schedule->seminar->materials)
                                    @foreach($booking->schedule->seminar->materials as $material)
                                        <li class="text-sm text-gray-600">• {{ $material }}</li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800 mb-2">注意事項</h4>
                            <ul class="space-y-1">
                                <li class="text-sm text-gray-600">• 開始15分前までに受付をお済ませください</li>
                                <li class="text-sm text-gray-600">• 遅刻される場合はお電話でご連絡ください</li>
                                <li class="text-sm text-gray-600">• 録音・録画はご遠慮ください</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('ics.schedule', $booking->schedule) }}" 
                       class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2v12a2 2 0 002 2z"/>
                        </svg>
                        カレンダーに追加
                    </a>
                    <a href="{{ route('schedules.index') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors">
                        他の講座を見る
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection