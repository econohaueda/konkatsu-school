@extends('layouts.base')

@section('title', $instructor->name . ' | 講師紹介 | 婚活教習所')

@section('main-class', 'bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen')

@section('content')
<div class="py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ url('/') }}" class="text-blue-600 hover:text-blue-800">ホーム</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><a href="{{ route('instructors.index') }}" class="text-blue-600 hover:text-blue-800">講師紹介</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><span class="text-gray-600">{{ $instructor->name }}</span></li>
            </ol>
        </nav>

        <!-- Instructor Profile Card -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-8">
            <div class="md:flex">
                <!-- Photo Section -->
                <div class="md:w-1/3">
                    @if($instructor->photo_url)
                        <img src="{{ $instructor->photo_url }}" alt="{{ $instructor->name }}" 
                             class="w-full h-80 md:h-full object-cover">
                    @else
                        <div class="w-full h-80 md:h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <div class="text-white text-center">
                                <div class="text-8xl mb-4">👨‍🏫</div>
                                <p class="text-2xl font-bold">{{ $instructor->name }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Profile Info Section -->
                <div class="md:w-2/3 p-8">
                    <!-- Header -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h1 class="text-4xl font-bold text-blue-800">{{ $instructor->name }}</h1>
                            <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium">
                                アクティブ講師
                            </span>
                        </div>
                        <p class="text-xl text-blue-600 font-medium">婚活コンサルタント</p>
                    </div>

                    <!-- Expertise Tags -->
                    @if($instructor->expertise)
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-3">専門分野</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach(explode(', ', $instructor->expertise) as $skill)
                                    <span class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-full text-sm font-medium shadow-lg">
                                        {{ trim($skill) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <div class="text-2xl font-bold text-blue-800">{{ $instructor->schedules->count() }}</div>
                            <div class="text-sm text-blue-600">担当講座数</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <div class="text-2xl font-bold text-blue-800">{{ $instructor->schedules->count() * 15 }}+</div>
                            <div class="text-sm text-blue-600">指導実績</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <div class="text-2xl font-bold text-blue-800 flex items-center justify-center">
                                <svg class="h-6 w-6 text-yellow-400 fill-current mr-1" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                4.8
                            </div>
                            <div class="text-sm text-blue-600">平均評価</div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-600 text-sm mb-2">📧 {{ $instructor->email }}</p>
                        <p class="text-gray-600 text-sm">🕒 予約可能時間：平日 10:00-18:00、土曜 10:00-16:00</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bio Section -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 mb-6">プロフィール</h2>
            <div class="prose max-w-none">
                <p class="text-gray-700 leading-relaxed text-lg">{{ $instructor->bio }}</p>
            </div>
        </div>

        <!-- Instructor Philosophy -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 mb-6">指導理念・アプローチ</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-blue-50 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-blue-800 mb-4">💡 指導理念</h3>
                    <p class="text-gray-700 leading-relaxed">
                        一人ひとりの個性を大切にし、その人らしい魅力を最大限に引き出すことを重視しています。
                        画一的なアドバイスではなく、パーソナライズされた指導でお一人おひとりの婚活成功をサポートします。
                    </p>
                </div>
                <div class="bg-blue-50 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-blue-800 mb-4">🎯 指導アプローチ</h3>
                    <p class="text-gray-700 leading-relaxed">
                        理論と実践のバランスを重視し、具体的なシチュエーションを想定したロールプレイングや
                        実際の体験を通じて、確実にスキルアップできるよう指導いたします。
                    </p>
                </div>
            </div>
        </div>

        <!-- Success Stories -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 mb-6">成功実績・受講生の声</h2>
            <div class="space-y-6">
                <div class="border-l-4 border-blue-500 pl-6 bg-blue-50 p-4 rounded-r-xl">
                    <p class="text-gray-700 italic mb-2">
                        "{{ $instructor->name }}先生のアドバイスのおかげで、自分の魅力を再発見できました。
                        3ヶ月で理想のパートナーと出会い、現在お付き合いしています！"
                    </p>
                    <p class="text-sm text-blue-600 font-medium">— 28歳 女性 会社員</p>
                </div>
                <div class="border-l-4 border-blue-500 pl-6 bg-blue-50 p-4 rounded-r-xl">
                    <p class="text-gray-700 italic mb-2">
                        "コミュニケーションが苦手でしたが、先生の具体的なアドバイスで会話力が向上。
                        婚活パーティーで初めてカップリングできました！"
                    </p>
                    <p class="text-sm text-blue-600 font-medium">— 32歳 男性 エンジニア</p>
                </div>
            </div>
        </div>

        @if($upcomingSchedules->isNotEmpty())
            <!-- Upcoming Seminars -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-blue-800 mb-6">{{ $instructor->name }}の今後の講座予定</h2>
                <div class="space-y-4">
                    @foreach($upcomingSchedules as $schedule)
                        <div class="border border-blue-200 rounded-xl p-6 hover:border-blue-400 transition-colors">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-bold text-blue-800">
                                    <a href="{{ route('seminars.show', $schedule->seminar) }}" class="hover:underline">
                                        {{ $schedule->seminar->title }}
                                    </a>
                                </h3>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $schedule->seminar->difficulty_level }}
                                </span>
                            </div>
                            <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $schedule->start_time->format('Y年m月d日 H:i') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $schedule->venue->name ?? '未定' }}
                                </div>
                            </div>
                            <p class="mt-3 text-gray-700">{{ Str::limit($schedule->seminar->overview, 100) }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-lg font-bold text-blue-600">
                                    ¥{{ number_format($schedule->seminar->price) }}
                                </span>
                                <a href="{{ route('seminars.show', $schedule->seminar) }}" 
                                   class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition-colors font-medium">
                                    詳細を見る
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Action Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">{{ $instructor->name }}の講座を受講しませんか？</h2>
            <p class="text-blue-100 mb-8 text-lg leading-relaxed">
                経験豊富な{{ $instructor->name }}による個別指導で、あなたの婚活を成功に導きます。<br>
                お気軽にご参加ください。
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('seminars.index') }}" 
                   class="inline-flex items-center px-8 py-3 bg-white text-blue-700 rounded-xl hover:bg-blue-50 transition-all font-bold shadow-lg transform hover:scale-105">
                    講座一覧を見る
                </a>
                @auth
                    <a href="{{ route('mypage.bookings') }}" 
                       class="inline-flex items-center px-8 py-3 bg-transparent border-2 border-white text-white rounded-xl hover:bg-white hover:text-blue-700 transition-all font-bold">
                        予約状況を確認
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
@endsection