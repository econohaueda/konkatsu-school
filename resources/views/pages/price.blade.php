@extends('layouts.app')

@section('title', '料金プラン | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">料金プラン</h1>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                あなたに最適な婚活サポートプランをお選びください。<br>
                全てのプランで経験豊富な講師によるプロフェッショナルな指導を受けられます。
            </p>
        </div>

        <!-- Pricing Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- Basic Plan -->
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">ベーシックプラン</h3>
                    <p class="text-gray-600 mb-4">婚活を始めたい方におすすめ</p>
                    <div class="text-4xl font-bold text-pink-600 mb-2">¥8,000</div>
                    <div class="text-gray-500">1講座あたり</div>
                </div>
                
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">基礎講座への参加</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">講座資料の配布</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">質疑応答時間</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">修了証明書</span>
                    </li>
                </ul>
                
                <a href="{{ route('seminars.index') }}" 
                   class="w-full bg-gray-100 text-gray-700 text-center py-3 px-4 rounded-lg hover:bg-gray-200 transition-colors block font-medium">
                    講座を選ぶ
                </a>
            </div>

            <!-- Premium Plan -->
            <div class="bg-white rounded-lg shadow-lg border-2 border-pink-500 p-8 relative">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-pink-500 text-white px-4 py-1 rounded-full text-sm font-medium">おすすめ</span>
                </div>
                
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">プレミアムプラン</h3>
                    <p class="text-gray-600 mb-4">本格的に婚活に取り組みたい方に</p>
                    <div class="text-4xl font-bold text-pink-600 mb-2">¥25,000</div>
                    <div class="text-gray-500">月額（講座受け放題）</div>
                </div>
                
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">全講座への参加可能</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">個別コンサルティング（月1回）</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">プロフィール添削サービス</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">LINE相談サポート</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">専用資料・動画コンテンツ</span>
                    </li>
                </ul>
                
                <a href="{{ route('seminars.index') }}" 
                   class="w-full bg-pink-600 text-white text-center py-3 px-4 rounded-lg hover:bg-pink-700 transition-colors block font-medium">
                    詳しく見る
                </a>
            </div>

            <!-- VIP Plan -->
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">VIPプラン</h3>
                    <p class="text-gray-600 mb-4">最短で結婚相手を見つけたい方に</p>
                    <div class="text-4xl font-bold text-pink-600 mb-2">¥50,000</div>
                    <div class="text-gray-500">月額（完全個別サポート）</div>
                </div>
                
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">プレミアムプラン内容全て</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">専属コンサルタント</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">週1回の個別面談</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">デートプラン提案</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="h-5 w-5 text-pink-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">24時間電話サポート</span>
                    </li>
                </ul>
                
                <a href="{{ route('seminars.index') }}" 
                   class="w-full bg-gray-100 text-gray-700 text-center py-3 px-4 rounded-lg hover:bg-gray-200 transition-colors block font-medium">
                    お問い合わせ
                </a>
            </div>
        </div>

        <!-- Additional Services -->
        <div class="bg-gray-50 rounded-lg p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">追加サービス</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">プロフィール写真撮影</h3>
                    <p class="text-2xl font-bold text-pink-600 mb-1">¥15,000</p>
                    <p class="text-sm text-gray-600">プロカメラマンによる撮影</p>
                </div>

                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c1.1 0 2 .9 2 2v1M7 7v10c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7M7 7H3c-1.1 0-2 .9-2 2v8c1.1 0 2 .9 2 2h4"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">ファッションコーディネート</h3>
                    <p class="text-2xl font-bold text-pink-600 mb-1">¥12,000</p>
                    <p class="text-sm text-gray-600">スタイリストによる提案</p>
                </div>

                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">お見合い同行サポート</h3>
                    <p class="text-2xl font-bold text-pink-600 mb-1">¥20,000</p>
                    <p class="text-sm text-gray-600">初回デート付き添い</p>
                </div>

                <div class="text-center">
                    <div class="bg-pink-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">恋愛心理学講座</h3>
                    <p class="text-2xl font-bold text-pink-600 mb-1">¥8,000</p>
                    <p class="text-sm text-gray-600">特別セミナー</p>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">料金に関するよくある質問</h2>
            <div class="space-y-6">
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Q. 講座の料金に含まれるものは何ですか？</h3>
                    <p class="text-gray-700">A. 講座受講料、テキスト代、修了証明書発行料が含まれます。追加費用は一切かかりません。</p>
                </div>
                
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Q. 月額プランの解約はいつでも可能ですか？</h3>
                    <p class="text-gray-700">A. はい、いつでも解約可能です。解約希望月の10日までにご連絡いただければ、その月末で解約となります。</p>
                </div>
                
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Q. 支払い方法は何がありますか？</h3>
                    <p class="text-gray-700">A. クレジットカード、銀行振込、PayPayでのお支払いが可能です。月額プランはクレジットカードのみとなります。</p>
                </div>
                
                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Q. 返金保証はありますか？</h3>
                    <p class="text-gray-700">A. 講座開始から7日以内であれば、理由を問わず全額返金いたします。詳細は利用規約をご確認ください。</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection