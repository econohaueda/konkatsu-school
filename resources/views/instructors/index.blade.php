@extends('layouts.base')

@section('title', '講師紹介 | 婚活教習所')

@section('main-class', 'bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen')

@push('styles')
<style>
    .instructor-card {
        transition: all 0.3s ease;
    }
    .instructor-card:hover {
        transform: translateY(-4px);
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-blue-800 mb-4">プロフェッショナル講師陣</h1>
            <p class="text-xl text-blue-600 max-w-3xl mx-auto leading-relaxed">
                豊富な経験と実績を持つ婚活のプロフェッショナルたちが、あなたの理想のパートナー探しを全力でサポートします。<br>
                それぞれ異なる専門分野を持つ講師陣が、様々な角度からアドバイスをご提供いたします。
            </p>
        </div>

        @if($instructors->isNotEmpty())
            <!-- Instructors Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                @foreach($instructors as $instructor)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <!-- Photo -->
                    <div class="relative">
                        @if($instructor->photo_url)
                            <img src="{{ $instructor->photo_url }}" alt="{{ $instructor->name }}" 
                                 class="w-full h-64 object-cover">
                        @else
                            <div class="w-full h-64 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <div class="text-white text-center">
                                    <div class="text-6xl mb-2">👨‍🏫</div>
                                    <p class="font-medium text-lg">{{ $instructor->name }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Expertise Badge -->
                        @if($instructor->expertise)
                            <div class="absolute top-4 left-4">
                                <span class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium shadow-lg">
                                    {{ explode(', ', $instructor->expertise)[0] }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <!-- Name & Title -->
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-blue-800 mb-1">{{ $instructor->name }}</h3>
                            <p class="text-blue-600 font-medium text-sm">婚活コンサルタント</p>
                        </div>

                        <!-- Bio -->
                        <div class="mb-4">
                            <p class="text-gray-600 text-sm line-clamp-3">{{ Str::limit($instructor->bio, 120) }}</p>
                        </div>

                        <!-- Stats -->
                        <div class="mb-4 flex items-center justify-between text-sm">
                            <span class="text-gray-500">担当講座数</span>
                            <span class="font-semibold text-blue-700">{{ $instructor->schedules_count ?? 0 }}件</span>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('instructors.show', $instructor) }}" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white text-center py-3 rounded-xl font-medium hover:from-blue-700 hover:to-blue-800 transition-all transform hover:scale-105">
                            詳細プロフィール
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($instructors->hasPages())
                <div class="flex justify-center">
                    {{ $instructors->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="mb-4">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">講師情報がありません</h3>
                    <p class="text-gray-600">現在表示できる講師情報がありません。</p>
                </div>
            </div>
        @endif

        <!-- Features Section -->
        <div class="mt-16 bg-white rounded-2xl shadow-lg p-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-800 mb-4">当教習所の講師の特徴</h2>
                <p class="text-blue-600 text-lg">
                    すべての講師が豊富な経験と実績を持つプロフェッショナルです
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-blue-100 rounded-full p-4 w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-3">豊富な実績</h3>
                    <p class="text-gray-600 leading-relaxed">数百組のカップルを成婚に導いた実績を持つ経験豊富な講師陣です。</p>
                </div>

                <div class="text-center">
                    <div class="bg-blue-100 rounded-full p-4 w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-3">個別サポート</h3>
                    <p class="text-gray-600 leading-relaxed">一人ひとりの悩みや状況に寄り添った、きめ細やかなサポートを提供します。</p>
                </div>

                <div class="text-center">
                    <div class="bg-blue-100 rounded-full p-4 w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-3">専門知識</h3>
                    <p class="text-gray-600 leading-relaxed">コミュニケーション、ファッション、メンタルケアなど各分野の専門家です。</p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-16 bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">プロの指導で婚活を成功させませんか？</h2>
            <p class="text-blue-100 mb-8 text-lg leading-relaxed">
                経験豊富な講師陣があなたの婚活を全力でサポートします。<br>
                まずは気軽に講座にご参加ください。
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('seminars.index') }}" 
                   class="inline-flex items-center px-8 py-3 bg-white text-blue-700 rounded-xl hover:bg-blue-50 transition-all font-bold shadow-lg transform hover:scale-105">
                    講座を探す
                </a>
                @auth
                    <a href="{{ route('mypage') }}" 
                       class="inline-flex items-center px-8 py-3 bg-transparent border-2 border-white text-white rounded-xl hover:bg-white hover:text-blue-700 transition-all font-bold">
                        マイページ
                    </a>
                @else
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center px-8 py-3 bg-transparent border-2 border-white text-white rounded-xl hover:bg-white hover:text-blue-700 transition-all font-bold">
                        無料会員登録
                    </a>
                @endauth
            </div>
            </div>
        </div>
    </div>
</div>
@endsection