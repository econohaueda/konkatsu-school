@extends('layouts.base')

@section('title', $seminar->title . ' - 婚活教習所')

@section('content')
    <!-- パンくずリスト -->
    <nav class="bg-white py-3 border-b">
        <div class="container mx-auto px-4">
            <div class="flex items-center space-x-2 text-sm">
                <a href="/" class="text-konkatsu-primary hover:text-konkatsu-accent">ホーム</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="{{ route('seminars.index') }}" class="text-konkatsu-primary hover:text-konkatsu-accent">講座・イベント</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-600">{{ $seminar->title }}</span>
            </div>
        </div>
    </nav>

    <!-- メインコンテンツ -->
    <main class="py-8">
        <div class="container mx-auto px-4">
            <!-- 成功・エラーメッセージ -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- メイン情報 -->
                <div class="lg:col-span-2">
                    <!-- セミナー基本情報 -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
                        <div class="relative h-64 bg-gradient-to-r from-konkatsu-primary to-konkatsu-secondary">
                            @if($seminar->image_url)
                                <img src="{{ asset('storage/' . $seminar->image_url) }}" alt="{{ $seminar->title }}画像" class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                            @else
                                <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                            @endif
                            <div class="relative z-10 h-full flex items-center justify-center">
                                <div class="text-center text-white">
                                    <div class="text-sm mb-2">
                                        @switch($seminar->difficulty_level)
                                            @case('beginner')
                                                <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">初級</span>
                                                @break
                                            @case('intermediate')
                                                <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">中級</span>
                                                @break
                                            @case('advanced')
                                                <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">上級</span>
                                                @break
                                            @default
                                                <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">実践</span>
                                        @endswitch
                                    </div>
                                    <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $seminar->title }}</h1>
                                    <p class="text-lg opacity-90">{{ $seminar->short_description }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <!-- 詳細説明 -->
                            <div class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-800 mb-4">
                                    <i class="fas fa-info-circle text-konkatsu-primary mr-2"></i>
                                    詳細説明
                                </h2>
                                <div class="text-gray-600 leading-relaxed">
                                    {!! nl2br(e($seminar->description)) !!}
                                </div>
                            </div>

                            <!-- 講座プログラム -->
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">
                                    <i class="fas fa-list-ol text-konkatsu-primary mr-2"></i>
                                    講座プログラム
                                </h3>
                                <div class="bg-gray-50 p-6 rounded-lg">
                                    <div class="space-y-4">
                                        @switch($seminar->difficulty_level)
                                            @case('beginner')
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-primary text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">1</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">婚活の基礎知識</h4>
                                                        <p class="text-gray-600 text-sm">結婚相談所と他の婚活サービスの違い、婚活の流れを学びます</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-primary text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">2</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">プロフィール作成のコツ</h4>
                                                        <p class="text-gray-600 text-sm">魅力的な自己紹介文の書き方、写真選びのポイントをお教えします</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-primary text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">3</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">コミュニケーションの基本</h4>
                                                        <p class="text-gray-600 text-sm">初対面での会話術、好印象を与える話し方を実践形式で学習</p>
                                                    </div>
                                                </div>
                                                @break
                                            @case('intermediate')
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-secondary text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">1</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">デート成功のテクニック</h4>
                                                        <p class="text-gray-600 text-sm">お相手に合わせたデートプランの立て方、話題作りのコツ</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-secondary text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">2</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">関係性を深めるスキル</h4>
                                                        <p class="text-gray-600 text-sm">相手の気持ちを理解し、信頼関係を築く方法を学びます</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-secondary text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">3</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">トラブル回避法</h4>
                                                        <p class="text-gray-600 text-sm">よくあるトラブル事例と対処法、適切な断り方のマナー</p>
                                                    </div>
                                                </div>
                                                @break
                                            @default
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-accent text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">1</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">模擬婚活パーティー</h4>
                                                        <p class="text-gray-600 text-sm">実際のパーティー形式で実践練習、リアルなフィードバック</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-accent text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">2</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">個別アドバイス</h4>
                                                        <p class="text-gray-600 text-sm">専門カウンセラーによる個別相談、改善点の具体的指導</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <div class="bg-konkatsu-accent text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-4 flex-shrink-0 mt-1">3</div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-800 mb-1">成功事例研究</h4>
                                                        <p class="text-gray-600 text-sm">実際の成功体験談から学ぶ、効果的なアプローチ方法</p>
                                                    </div>
                                                </div>
                                        @endswitch
                                    </div>
                                </div>
                            </div>

                            <!-- 得られるスキル -->
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">
                                    <i class="fas fa-medal text-konkatsu-primary mr-2"></i>
                                    この講座で身につくスキル
                                </h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    @switch($seminar->difficulty_level)
                                        @case('beginner')
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-primary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-comments text-konkatsu-primary mr-2"></i>
                                                    <span class="font-semibold">基本的なコミュニケーション力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">相手との自然な会話ができるようになります</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-primary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-user-edit text-konkatsu-primary mr-2"></i>
                                                    <span class="font-semibold">魅力的な自己表現力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">自分の魅力を相手に伝える方法を習得</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-primary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-heart text-konkatsu-primary mr-2"></i>
                                                    <span class="font-semibold">婚活マインドセット</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">前向きに婚活に取り組む心構えを身につけます</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-primary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-calendar-check text-konkatsu-primary mr-2"></i>
                                                    <span class="font-semibold">婚活計画立案力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">効率的な婚活スケジュールの組み方</p>
                                            </div>
                                            @break
                                        @case('intermediate')
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-secondary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-wine-glass text-konkatsu-secondary mr-2"></i>
                                                    <span class="font-semibold">デートエスコート力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">相手に喜んでもらえるデートプランニング</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-secondary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-search-heart text-konkatsu-secondary mr-2"></i>
                                                    <span class="font-semibold">相手理解力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">お相手の気持ちや価値観を理解する力</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-secondary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-handshake text-konkatsu-secondary mr-2"></i>
                                                    <span class="font-semibold">関係構築力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">継続的で良好な関係を築くスキル</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-secondary">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-balance-scale text-konkatsu-secondary mr-2"></i>
                                                    <span class="font-semibold">判断力・決断力</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">適切なタイミングでの判断・決断ができる</p>
                                            </div>
                                            @break
                                        @default
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-accent">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-crown text-konkatsu-accent mr-2"></i>
                                                    <span class="font-semibold">実践的な婚活スキル</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">実際の婚活シーンで即座に活用できる技術</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-accent">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-magic text-konkatsu-accent mr-2"></i>
                                                    <span class="font-semibold">魅力向上テクニック</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">自分の魅力を最大限に引き出す方法</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-accent">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-trophy text-konkatsu-accent mr-2"></i>
                                                    <span class="font-semibold">成功への戦略立案</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">個人に最適化された婚活戦略の構築</p>
                                            </div>
                                            <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-4 rounded-lg border-l-4 border-konkatsu-accent">
                                                <div class="flex items-center mb-2">
                                                    <i class="fas fa-graduation-cap text-konkatsu-accent mr-2"></i>
                                                    <span class="font-semibold">結婚相談所入会準備</span>
                                                </div>
                                                <p class="text-gray-600 text-sm">結婚相談所で成功するための万全な準備</p>
                                            </div>
                                    @endswitch
                                </div>
                            </div>

                            <!-- セミナー情報 -->
                            <div class="grid md:grid-cols-2 gap-6 mb-8">
                                <div class="bg-konkatsu-light p-4 rounded-lg">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-clock text-konkatsu-primary mr-2"></i>
                                        <span class="font-semibold">所要時間</span>
                                    </div>
                                    <p class="text-gray-600">{{ $seminar->duration }}分</p>
                                </div>

                                <div class="bg-konkatsu-light p-4 rounded-lg">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-users text-konkatsu-primary mr-2"></i>
                                        <span class="font-semibold">定員</span>
                                    </div>
                                    <p class="text-gray-600">{{ $seminar->capacity }}名</p>
                                </div>

                                <div class="bg-konkatsu-light p-4 rounded-lg">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-yen-sign text-konkatsu-primary mr-2"></i>
                                        <span class="font-semibold">料金</span>
                                    </div>
                                    <p class="text-gray-600">¥{{ number_format($seminar->price) }}</p>
                                </div>

                                <div class="bg-konkatsu-light p-4 rounded-lg">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-star text-konkatsu-primary mr-2"></i>
                                        <span class="font-semibold">難易度</span>
                                    </div>
                                    <p class="text-gray-600">
                                        @switch($seminar->difficulty_level)
                                            @case('beginner')
                                                初級（婚活未経験者向け）
                                                @break
                                            @case('intermediate')
                                                中級（婚活経験者向け）
                                                @break
                                            @case('advanced')
                                                上級（婚活スキル向上）
                                                @break
                                            @default
                                                実践（実際の婚活体験）
                                        @endswitch
                                    </p>
                                </div>
                            </div>

                            <!-- こんな方におすすめ -->
                            @if($seminar->overview)
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">
                                    <i class="fas fa-target text-konkatsu-primary mr-2"></i>
                                    こんな方におすすめ
                                </h3>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="text-gray-600 leading-relaxed">
                                        {!! nl2br(e($seminar->overview)) !!}
                                    </div>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>

                    <!-- レビュー -->
                    @if($seminar->approvedReviews->count() > 0)
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">
                            <i class="fas fa-comments text-konkatsu-primary mr-2"></i>
                            受講者レビュー
                        </h3>
                        <div class="space-y-6">
                            @foreach($seminar->approvedReviews as $review)
                            <div class="border-b border-gray-200 pb-6 last:border-0">
                                <div class="flex items-center mb-3">
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="fas fa-star text-yellow-400"></i>
                                            @else
                                                <i class="fas fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="ml-2 text-sm text-gray-600">{{ $review->user->name ?? '匿名' }}</span>
                                    <span class="ml-auto text-sm text-gray-500">{{ $review->created_at->format('Y年m月d日') }}</span>
                                </div>
                                <p class="text-gray-600 leading-relaxed">{{ $review->comment }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- サイドバー -->
                <div class="space-y-6">
                    <!-- 予約カード -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-2xl font-bold text-konkatsu-primary mb-6 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-2xl"></i>
                            開催スケジュール
                        </h3>
                        @if($upcomingSchedules->count() > 0)
                            <div class="space-y-6">
                                @foreach($upcomingSchedules as $schedule)
                                <div class="border border-gray-300 rounded-xl p-6 bg-white shadow flex flex-col items-center text-center gap-4">
                                    <div class="text-xl font-bold text-konkatsu-primary flex items-center gap-2 justify-center">
                                        <i class="fas fa-calendar-day"></i>
                                        {{ $schedule->start_datetime->format('Y年m月d日') }}
                                    </div>
                                    <div class="text-base text-gray-700 font-semibold">
                                        {{ $schedule->start_datetime->format('H:i') }} - {{ $schedule->end_datetime->format('H:i') }}
                                    </div>
                                    <div class="flex flex-col items-center gap-1 w-full">
                                        @php $zan = $schedule->capacity - $schedule->bookings_count; @endphp
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-base font-semibold bg-gray-100 text-gray-800 w-full max-w-xs border border-gray-200">
                                            <i class="fas fa-users mr-2"></i>
                                            残席: <span class="ml-1 text-lg">{{ $zan > 0 ? $zan : 0 }}</span>名
                                        </span>
                                        @if($zan <= 3 && $zan > 0)
                                            <span class="inline-block bg-yellow-50 text-yellow-700 text-xs font-bold px-2 py-0.5 rounded-full border border-yellow-100">残りわずか</span>
                                        @elseif($zan == 0)
                                            <span class="inline-block bg-gray-200 text-gray-500 text-xs font-bold px-2 py-0.5 rounded-full border border-gray-300">満席</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-col items-center gap-1 w-full">
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-medium bg-blue-50 text-blue-800 w-full max-w-xs border border-blue-100">
                                            <i class="fas fa-user-tie mr-2"></i>講師: {{ $schedule->instructor->name }}
                                        </span>
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-medium bg-purple-50 text-purple-800 w-full max-w-xs border border-purple-100">
                                            <i class="fas fa-map-marker-alt mr-2"></i>会場: {{ $schedule->venue->name }}
                                        </span>
                                    </div>
                                    <div class="flex flex-col items-center gap-2 w-full mt-2">
                                        @auth
                                            @if(in_array($schedule->id, $userBookings))
                                                <div class="bg-green-50 text-green-700 text-sm px-3 py-2 rounded text-center w-full max-w-xs border border-green-100">
                                                    <i class="fas fa-check-circle mr-1"></i>予約済み
                                                </div>
                                            @elseif($zan == 0)
                                                <div class="bg-gray-100 text-gray-500 text-sm px-3 py-2 rounded text-center w-full max-w-xs border border-gray-200">
                                                    満席
                                                </div>
                                            @else
                                                <form action="{{ route('seminars.book', $seminar) }}" method="POST" class="w-full max-w-xs">
                                                    @csrf
                                                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                                    <button type="submit" class="w-full bg-konkatsu-primary text-white py-2 px-4 rounded hover:bg-konkatsu-accent transition-colors">
                                                        <i class="fas fa-calendar-plus mr-1"></i>予約する
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}" class="block w-full bg-konkatsu-primary text-white py-2 px-4 rounded hover:bg-konkatsu-accent transition-colors text-center max-w-xs mx-auto">
                                                <i class="fas fa-sign-in-alt mr-1"></i>ログインして予約
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-calendar-times text-4xl mb-4"></i>
                                <p>現在、予定されているスケジュールはありません</p>
                            </div>
                        @endif

                        <!-- よくある質問 -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-6">
                                <i class="fas fa-question-circle text-konkatsu-primary mr-2"></i>
                                よくある質問
                            </h3>
                            <div class="space-y-4">
                                <div class="border border-gray-200 rounded-lg">
                                    <button class="w-full px-4 py-3 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-between faq-toggle" data-target="faq1">
                                        <span class="font-medium text-gray-800">婚活未経験者でも参加できますか？</span>
                                        <i class="fas fa-chevron-down text-gray-500 transform transition-transform"></i>
                                    </button>
                                    <div id="faq1" class="px-4 py-3 bg-white hidden">
                                        <p class="text-gray-600">はい、もちろんです。むしろ未経験者の方が多く、基礎から丁寧に指導します。安心してご参加ください。</p>
                                    </div>
                                </div>
                                
                                <div class="border border-gray-200 rounded-lg">
                                    <button class="w-full px-4 py-3 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-between faq-toggle" data-target="faq2">
                                        <span class="font-medium text-gray-800">参加に必要な持ち物はありますか？</span>
                                        <i class="fas fa-chevron-down text-gray-500 transform transition-transform"></i>
                                    </button>
                                    <div id="faq2" class="px-4 py-3 bg-white hidden">
                                        <p class="text-gray-600">筆記用具とやる気だけで十分です。資料やテキストはこちらでご用意します。</p>
                                    </div>
                                </div>

                                <div class="border border-gray-200 rounded-lg">
                                    <button class="w-full px-4 py-3 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-between faq-toggle" data-target="faq3">
                                        <span class="font-medium text-gray-800">受講後のサポートはありますか？</span>
                                        <i class="fas fa-chevron-down text-gray-500 transform transition-transform"></i>
                                    </button>
                                    <div id="faq3" class="px-4 py-3 bg-white hidden">
                                        <p class="text-gray-600">はい。受講後30日間はメールでの無料相談を受け付けています。また、受講生限定のコミュニティもご用意しています。</p>
                                    </div>
                                </div>

                                <div class="border border-gray-200 rounded-lg">
                                    <button class="w-full px-4 py-3 text-left bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-between faq-toggle" data-target="faq4">
                                        <span class="font-medium text-gray-800">キャンセルはできますか？</span>
                                        <i class="fas fa-chevron-down text-gray-500 transform transition-transform"></i>
                                    </button>
                                    <div id="faq4" class="px-4 py-3 bg-white hidden">
                                        <p class="text-gray-600">開催日3日前までは無料でキャンセル可能です。それ以降はキャンセル料が発生する場合があります。</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 関連セミナー -->
                    @if($relatedSeminars->count() > 0)
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-lightbulb text-konkatsu-primary mr-2"></i>
                            関連する講座
                        </h3>
                        <div class="space-y-4">
                            @foreach($relatedSeminars as $related)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                <h4 class="font-semibold text-gray-800 mb-2">{{ $related->title }}</h4>
                                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($related->short_description, 80) }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-konkatsu-primary">¥{{ number_format($related->price) }}</span>
                                    <a href="{{ route('seminars.show', $related) }}" class="text-konkatsu-primary hover:text-konkatsu-accent text-sm">
                                        詳細 <i class="fas fa-chevron-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- お問い合わせ -->
                    <div class="bg-konkatsu-light rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-question-circle text-konkatsu-primary mr-2"></i>
                            お困りですか？
                        </h3>
                        <p class="text-sm text-gray-600 mb-4">
                            セミナーに関するご質問やご不明な点がございましたら、お気軽にお問い合わせください。
                        </p>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center">
                                <i class="fas fa-phone text-konkatsu-primary mr-2"></i>
                                <span>03-1234-5678</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-konkatsu-primary mr-2"></i>
                                <span>info@konkatsu-school.com</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock text-konkatsu-primary mr-2"></i>
                                <span>平日 10:00-18:00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // FAQアコーディオン
        document.addEventListener('DOMContentLoaded', function() {
            const faqToggles = document.querySelectorAll('.faq-toggle');
            
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const target = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    
                    // 他のFAQを閉じる
                    faqToggles.forEach(otherToggle => {
                        if (otherToggle !== this) {
                            const otherTargetId = otherToggle.getAttribute('data-target');
                            const otherTarget = document.getElementById(otherTargetId);
                            const otherIcon = otherToggle.querySelector('i');
                            
                            otherTarget.classList.add('hidden');
                            otherIcon.classList.remove('rotate-180');
                        }
                    });
                    
                    // クリックしたFAQをトグル
                    target.classList.toggle('hidden');
                    icon.classList.toggle('rotate-180');
                });
            });
        });
        
        // スムーススクロール
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
@endsection