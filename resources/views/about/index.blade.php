@extends('layouts.base')

@section('title', '当サイトについて | 婚活教習所')

@section('main-class', 'bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen')

@push('styles')
<style>
    .feature-card {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    }
    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .timeline-item {
        position: relative;
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 40px;
        bottom: -20px;
        width: 2px;
        background: linear-gradient(to bottom, #3b82f6, #1e40af);
    }
    .timeline-item:last-child::before {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- ページヘッダー -->
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-blue-800 mb-4">当サイトについて</h1>
            <p class="text-xl text-blue-600 max-w-3xl mx-auto leading-relaxed">
                婚活教習所は、結婚相談所入会前に必要なスキルを身につけていただく<br>
                専門的な教育機関です。
            </p>
        </div>

        <!-- ミッションセクション -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-800 mb-4">私たちのミッション</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-8"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-blue-700 mb-6">一人ひとりの婚活成功をサポート</h3>
                    <p class="text-gray-700 leading-relaxed mb-6">
                        婚活教習所は、「すべての人が理想のパートナーと出会い、幸せな結婚生活を送る」ことを目標としています。
                        結婚相談所に入会する前に、必要なコミュニケーション能力、自己表現力、マナーなどを総合的に身につけていただくことで、
                        より効率的で成功率の高い婚活をサポートします。
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        私たちは単なる技術指導だけでなく、一人ひとりの内面的な成長も重視し、
                        自信を持って婚活に取り組めるよう全面的にサポートいたします。
                    </p>
                </div>
                <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl p-8 text-center">
                    <div class="text-6xl mb-6">💍</div>
                    <div class="text-lg font-bold text-blue-800 mb-4">成婚実績</div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="bg-white rounded-lg p-4">
                            <div class="text-2xl font-bold text-blue-600">1,240+</div>
                            <div class="text-gray-600">卒業生数</div>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <div class="text-2xl font-bold text-blue-600">92%</div>
                            <div class="text-gray-600">成婚率</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 特徴セクション -->
        <div class="mb-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-800 mb-4">婚活教習所の特徴</h2>
                <p class="text-gray-600">他の婚活サービスとは異なる、当教習所独自の特徴をご紹介します</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="feature-card rounded-2xl shadow-lg p-8 text-center">
                    <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-4">体系的なカリキュラム</h3>
                    <p class="text-gray-700">基礎から上級まで段階的に学べる体系的なカリキュラムで、確実にスキルアップできます。</p>
                </div>

                <div class="feature-card rounded-2xl shadow-lg p-8 text-center">
                    <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-4">プロ講師による指導</h3>
                    <p class="text-gray-700">婚活コンサルタントとして豊富な経験を持つプロフェッショナルが直接指導いたします。</p>
                </div>

                <div class="feature-card rounded-2xl shadow-lg p-8 text-center">
                    <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-4">個別評価システム</h3>
                    <p class="text-gray-700">客観的な評価システムで現在のスキルレベルを把握し、最適な学習プランを提案します。</p>
                </div>
            </div>
        </div>

        <!-- サービス提供の流れ -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-800 mb-4">サービス提供の流れ</h2>
                <p class="text-gray-600">入会から卒業までの一連の流れをご紹介します</p>
            </div>

            <div class="max-w-4xl mx-auto">
                <div class="space-y-8">
                    <div class="timeline-item flex items-start">
                        <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mr-6 relative z-10">1</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-blue-800 mb-2">無料相談・評価診断</h3>
                            <p class="text-gray-700">まずは無料相談で現在の状況をお聞きし、婚活偏差値診断で客観的なスキルレベルを測定します。</p>
                        </div>
                    </div>

                    <div class="timeline-item flex items-start">
                        <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mr-6 relative z-10">2</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-blue-800 mb-2">カリキュラム策定</h3>
                            <p class="text-gray-700">診断結果を基に、お客様に最適な学習プランとカリキュラムを策定します。</p>
                        </div>
                    </div>

                    <div class="timeline-item flex items-start">
                        <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mr-6 relative z-10">3</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-blue-800 mb-2">講座・個別指導</h3>
                            <p class="text-gray-700">グループ講座と個別指導を組み合わせて、効率的にスキルアップを図ります。</p>
                        </div>
                    </div>

                    <div class="timeline-item flex items-start">
                        <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mr-6 relative z-10">4</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-blue-800 mb-2">実践・フィードバック</h3>
                            <p class="text-gray-700">学んだスキルを実践で活かし、講師からの詳細なフィードバックを受けて改善を図ります。</p>
                        </div>
                    </div>

                    <div class="timeline-item flex items-start">
                        <div class="bg-green-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm mr-6 relative z-10">5</div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-green-800 mb-2">卒業・アフターサポート</h3>
                            <p class="text-gray-700">目標達成後も継続的にサポートし、実際の婚活成功まで見守ります。</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 運営情報 -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-800 mb-4">運営情報</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-xl font-bold text-blue-700 mb-6">会社概要</h3>
                    <div class="space-y-4">
                        <div class="flex">
                            <div class="w-24 text-gray-600 font-medium">会社名</div>
                            <div class="text-gray-800">株式会社婚活教習所</div>
                        </div>
                        <div class="flex">
                            <div class="w-24 text-gray-600 font-medium">設立</div>
                            <div class="text-gray-800">2018年4月</div>
                        </div>
                        <div class="flex">
                            <div class="w-24 text-gray-600 font-medium">代表者</div>
                            <div class="text-gray-800">代表取締役 山田 太郎</div>
                        </div>
                        <div class="flex">
                            <div class="w-24 text-gray-600 font-medium">所在地</div>
                            <div class="text-gray-800">東京都渋谷区〇〇 1-2-3</div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-blue-700 mb-6">お問い合わせ</h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <div>
                                <div class="text-gray-800 font-medium">03-1234-5678</div>
                                <div class="text-gray-600 text-sm">平日 9:00-18:00</div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <div class="text-gray-800">info@konkatsu-kyoshusho.jp</div>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div class="text-gray-800">
                                東京都渋谷区〇〇 1-2-3<br>
                                婚活ビル 5F
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTAセクション -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">理想のパートナーとの出会いを実現しませんか？</h2>
            <p class="text-blue-100 mb-8 text-lg leading-relaxed">
                婚活教習所で確実にスキルアップして、成功への第一歩を踏み出しましょう。<br>
                まずは無料相談からお気軽にお問い合わせください。
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('seminars.index') }}" 
                   class="inline-flex items-center px-8 py-3 bg-white text-blue-700 rounded-xl hover:bg-blue-50 transition-all font-bold shadow-lg transform hover:scale-105">
                    講座を見る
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
@endsection