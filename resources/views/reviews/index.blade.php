@extends('layouts.app')

@section('title', '受講者の声 | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">受講者の声</h1>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                婚活教習所の講座を受講された方々からいただいた貴重なご感想をご紹介します。<br>
                皆様の婚活成功体験が、これから始める方の励みになれば幸いです。
            </p>
        </div>

        @if($reviews->isNotEmpty())
            <!-- Reviews Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                @foreach($reviews as $review)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <!-- Rating -->
                    <div class="flex items-center mb-4">
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <svg class="h-5 w-5 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-gray-300 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                        <span class="ml-2 text-sm text-gray-600">({{ $review->rating }}/5)</span>
                    </div>

                    <!-- Comment -->
                    <blockquote class="text-gray-700 mb-4 line-clamp-4">
                        "{{ $review->comment }}"
                    </blockquote>

                    <!-- Seminar Info -->
                    <div class="mb-4 p-3 bg-pink-50 rounded-md">
                        <p class="text-sm font-medium text-pink-800">
                            {{ $review->seminar->title }}
                        </p>
                        @if($review->booking && $review->booking->schedule)
                            <p class="text-xs text-pink-600 mt-1">
                                {{ $review->booking->schedule->start_datetime->format('Y年m月') }}受講
                            </p>
                        @endif
                    </div>

                    <!-- Reviewer Info -->
                    <div class="border-t pt-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900">{{ $review->reviewer_name }}</p>
                                @if($review->show_company && $review->reviewer_company)
                                    <p class="text-sm text-gray-600">{{ $review->reviewer_company }}</p>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $review->approved_at->format('Y/m/d') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $reviews->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="mb-4">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">まだレビューがありません</h3>
                    <p class="text-gray-600 mb-6">
                        受講者の皆様からのご感想をお待ちしております。<br>
                        講座を受講された方は、ぜひレビューをお寄せください。
                    </p>
                    <a href="{{ route('seminars.index') }}" class="inline-flex items-center px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors">
                        講座一覧を見る
                    </a>
                </div>
            </div>
        @endif

        <!-- CTA Section -->
        <div class="mt-16 bg-gradient-to-r from-pink-500 to-rose-600 rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold text-white mb-4">あなたも婚活を成功させませんか？</h2>
            <p class="text-pink-100 mb-6 text-lg">
                多くの方が当教習所の講座で理想のパートナーと出会われています。<br>
                まずは基礎講座から始めてみませんか？
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('seminars.index') }}" 
                   class="inline-flex items-center px-8 py-3 bg-white text-pink-600 rounded-lg hover:bg-pink-50 transition-colors font-semibold">
                    講座を探す
                </a>
                <a href="{{ route('schedules.index') }}" 
                   class="inline-flex items-center px-8 py-3 bg-transparent border-2 border-white text-white rounded-lg hover:bg-white hover:text-pink-600 transition-colors font-semibold">
                    開催日程を見る
                </a>
            </div>
        </div>

        <!-- Success Stories Section -->
        <div class="mt-16">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">成婚実績</h2>
                <p class="text-gray-600">
                    当教習所の講座を受講された方々の成婚実績をご紹介します
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-6 w-24 h-24 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-12 w-12 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-pink-600 mb-2">1000+</h3>
                    <p class="text-gray-600">成婚カップル数</p>
                </div>

                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-6 w-24 h-24 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-12 w-12 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-pink-600 mb-2">85%</h3>
                    <p class="text-gray-600">受講者満足度</p>
                </div>

                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-6 w-24 h-24 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-12 w-12 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-pink-600 mb-2">6ヶ月</h3>
                    <p class="text-gray-600">平均交際開始期間</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.line-clamp-4 {
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush
@endsection