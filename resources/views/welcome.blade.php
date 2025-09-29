<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>婚活教習所 - 自信を持って結婚相談所に向かうために</title>
    <meta name="description" content="結婚相談所入会前に婚活スキルを身につけませんか？評価シートで婚活偏差値を診断、講座・実習イベントで婚活力をアップ！">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'japanese': ['Noto Sans JP', 'sans-serif']
                    },
                    colors: {
                        'konkatsu': {
                            'primary': '#1e40af',    // 深いブルー（メイン）
                            'secondary': '#ec4899',  // ピンク（サブ）
                            'accent': '#1e3a8a',     // 濃いブルー（アクセント）
                            'light': '#dbeafe',      // 薄いブルー（背景）
                            'dark': '#1e293b'       // ダークグレー（テキスト）
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .score-gauge {
            position: relative;
            width: 200px;
            height: 100px;
            background: conic-gradient(from 0deg at 50% 100%, #1e40af 0deg 60deg, #3b82f6 60deg 120deg, #60a5fa 120deg 180deg);
            border-radius: 100px 100px 0 0;
        }
        .auth-modal {
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="font-japanese bg-gray-50 antialiased">
    <!-- ヘッダー -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="text-2xl font-bold text-konkatsu-primary">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        <a href="{{ url('/') }}" class="hover:opacity-80 transition-opacity">婚活教習所</a>
                    </div>
                    <nav class="hidden md:flex space-x-6 ml-8">
                        <a href="{{ route('seminars.index') }}" 
                           class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('seminars.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                            講座・イベント
                        </a>
                        <a href="{{ route('instructors.index') }}" 
                           class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('instructors.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                            講師紹介
                        </a>
                        <a href="{{ route('testimonials.index') }}" 
                           class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('testimonials.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                            卒業生の声
                        </a>
                        <a href="{{ route('about.index') }}" 
                           class="text-gray-700 hover:text-konkatsu-primary transition-colors {{ request()->routeIs('about.*') ? 'text-konkatsu-primary font-semibold' : '' }}">
                            当サイトについて
                        </a>
                    </nav>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-konkatsu-primary">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span>{{ Auth::user()->name }}さん</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                                <a href="{{ route('mypage') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">
                                    <i class="fas fa-user mr-2"></i>マイページ
                                </a>
                                <a href="{{ route('mypage.scores') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">
                                    <i class="fas fa-chart-line mr-2"></i>スコア履歴
                                </a>
                                <a href="{{ route('mypage.bookings') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200">
                                    <i class="fas fa-calendar-check mr-2"></i>受講履歴
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-2"></i>ログアウト
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-konkatsu-primary text-white px-6 py-2 rounded-full hover:bg-blue-700 transition-colors">
                            <i class="fas fa-sign-in-alt mr-2"></i>ログイン
                        </a>
                        <a href="{{ route('register') }}" class="bg-konkatsu-secondary text-white px-6 py-2 rounded-full hover:bg-pink-700 transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>会員登録
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- メインヒーロー -->
    <section class="hero-gradient text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl font-bold mb-6 floating-animation">
                    結婚相談所入会前に<br>
                    <span class="text-yellow-300">婚活力を測定・向上</span>させませんか？
                </h1>
                <p class="text-xl mb-8 leading-relaxed">
                    婚活偏差値診断で現在地を把握し、講座・イベントで婚活スキルをアップ！<br>
                    自信を持って結婚相談所に向かうための準備をサポートします。
                </p>
                <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
                    <a href="#evaluation" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-konkatsu-light transition-colors shadow-lg">
                        <i class="fas fa-clipboard-check mr-3"></i>無料評価シートで診断開始
                    </a>
                    <a href="#seminars" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                        <i class="fas fa-calendar-alt mr-3"></i>講座・イベント一覧
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 婚活偏差値評価システム -->
    <section id="evaluation" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-line text-konkatsu-primary mr-3"></i>
                    婚活偏差値評価システム
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    科学的なアプローチで婚活力を数値化。あなたの強みと課題を明確にし、効率的なスキルアップをサポートします。
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- 評価項目 -->
                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-primary">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-comments text-konkatsu-primary mr-2"></i>
                            コミュニケーション力
                        </h3>
                        <p class="text-gray-600">会話力、聞く力、表現力を総合評価</p>
                    </div>

                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-secondary">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-heart text-konkatsu-secondary mr-2"></i>
                            第一印象・魅力度
                        </h3>
                        <p class="text-gray-600">外見、マナー、立ち振る舞いの印象度</p>
                    </div>

                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-accent">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-brain text-konkatsu-accent mr-2"></i>
                            自己認識・マインド
                        </h3>
                        <p class="text-gray-600">自己理解、目標設定、積極性の評価</p>
                    </div>

                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-primary">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-users text-konkatsu-primary mr-2"></i>
                            社交性・人間関係
                        </h3>
                        <p class="text-gray-600">人とのつながり方、チームワーク力</p>
                    </div>
                </div>

                <!-- スコア表示例 -->
                <div class="bg-gray-50 p-8 rounded-2xl">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">あなたの婚活偏差値</h3>
                        <div class="relative mx-auto" style="width: 200px; height: 120px;">
                            <div class="score-gauge mx-auto"></div>
                            <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 text-center">
                                <div class="text-3xl font-bold text-konkatsu-primary">65</div>
                                <div class="text-sm text-gray-600">偏差値</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">コミュニケーション力</span>
                            <div class="flex items-center">
                                <div class="w-32 h-2 bg-gray-200 rounded-full mr-3">
                                    <div class="w-20 h-2 bg-blue-500 rounded-full"></div>
                                </div>
                                <span class="text-sm font-semibold">62</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">第一印象・魅力度</span>
                            <div class="flex items-center">
                                <div class="w-32 h-2 bg-gray-200 rounded-full mr-3">
                                    <div class="w-24 h-2 bg-pink-500 rounded-full"></div>
                                </div>
                                <span class="text-sm font-semibold">68</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">自己認識・マインド</span>
                            <div class="flex items-center">
                                <div class="w-32 h-2 bg-gray-200 rounded-full mr-3">
                                    <div class="w-28 h-2 bg-green-500 rounded-full"></div>
                                </div>
                                <span class="text-sm font-semibold">72</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">社交性・人間関係</span>
                            <div class="flex items-center">
                                <div class="w-32 h-2 bg-gray-200 rounded-full mr-3">
                                    <div class="w-16 h-2 bg-yellow-500 rounded-full"></div>
                                </div>
                                <span class="text-sm font-semibold">55</span>
                            </div>
                        </div>
                    </div>

                    @auth
                        <button onclick="startEvaluation()" class="w-full mt-6 bg-konkatsu-accent text-white py-3 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-play mr-2"></i>評価を開始する
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="block w-full mt-6 bg-konkatsu-primary text-white py-3 rounded-lg hover:bg-blue-700 transition-colors text-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>ログインして評価開始
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- 講座・イベント一覧 -->
    <section id="seminars" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-calendar-alt text-konkatsu-primary mr-3"></i>
                    講座・イベント一覧
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    婚活力向上のための実践的な講座とイベントをご用意。段階的にスキルアップできるプログラム構成です。
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- セミナーカード例 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-48 relative">
                        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <div class="text-sm font-medium">コミュニケーション</div>
                            <div class="text-lg font-bold">会話力向上セミナー</div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-konkatsu-light text-konkatsu-primary text-xs font-medium px-2.5 py-0.5 rounded">初級</span>
                            <span class="text-sm text-gray-500">3時間</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">
                            婚活で重要な会話力を基礎から学べるセミナー。実践的なワークショップも含みます。
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-konkatsu-primary">¥8,000</span>
                            <a href="{{ route('seminars.show', 1) }}" class="bg-konkatsu-primary text-white px-4 py-2 rounded-lg hover:bg-konkatsu-accent transition-colors text-sm">
                                詳細を見る
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="bg-gradient-to-r from-pink-500 to-rose-600 h-48 relative">
                        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <div class="text-sm font-medium">魅力度アップ</div>
                            <div class="text-lg font-bold">第一印象改善講座</div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-konkatsu-light text-konkatsu-primary text-xs font-medium px-2.5 py-0.5 rounded">初級</span>
                            <span class="text-sm text-gray-500">2時間</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">
                            外見やマナー、話し方で第一印象を劇的に向上させる実践講座です。
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-konkatsu-primary">¥6,000</span>
                            <a href="{{ route('seminars.show', 2) }}" class="bg-konkatsu-secondary text-white px-4 py-2 rounded-lg hover:bg-konkatsu-primary transition-colors text-sm">
                                詳細を見る
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-48 relative">
                        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <div class="text-sm font-medium">実践イベント</div>
                            <div class="text-lg font-bold">婚活パーティー練習会</div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-konkatsu-light text-konkatsu-accent text-xs font-medium px-2.5 py-0.5 rounded">実践</span>
                            <span class="text-sm text-gray-500">4時間</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">
                            実際の婚活パーティーを模擬体験。講師からの個別フィードバック付き。
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-konkatsu-primary">¥12,000</span>
                            <a href="{{ route('seminars.show', 3) }}" class="bg-konkatsu-accent text-white px-4 py-2 rounded-lg hover:bg-konkatsu-primary transition-colors text-sm">
                                詳細を見る
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('seminars.index') }}" class="inline-flex items-center bg-konkatsu-primary text-white px-8 py-3 rounded-lg hover:bg-konkatsu-accent transition-colors text-lg">
                    <i class="fas fa-list mr-3"></i>すべての講座・イベントを見る
                </a>
            </div>
        </div>
    </section>

    <!-- 婚活通知表システム -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-certificate text-konkatsu-primary mr-3"></i>
                    婚活通知表・卒業証明書
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    成長の軌跡を可視化。PDF形式でダウンロード可能な通知表と、目標達成時の卒業証明書を発行します。
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="bg-gradient-to-br from-konkatsu-light to-blue-50 p-8 rounded-2xl shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">婚活通知表サンプル</h3>
                    <div class="bg-white p-6 rounded-lg border-2 border-konkatsu-light">
                        <div class="text-center mb-4">
                            <div class="text-lg font-bold">田中 花子 様</div>
                            <div class="text-sm text-gray-600">評価日: 2025年9月29日</div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm">総合偏差値</span>
                                <span class="font-bold text-lg text-konkatsu-primary">65</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm">受講講座数</span>
                                <span class="font-bold">8講座</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm">成長率</span>
                                <span class="font-bold text-konkatsu-secondary">+25%</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="text-xs text-center text-gray-600">
                                結婚相談所入会準備レベル: <span class="font-bold text-konkatsu-accent">十分</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-primary"
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-chart-bar text-konkatsu-primary mr-2"></i>
                            スコア推移グラフ
                        </h3>
                        <p class="text-gray-600">講座受講前後のスコア変化を視覚的に確認できます</p>
                    </div>

                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-accent"
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-award text-konkatsu-accent mr-2"></i>
                            個別フィードバック
                        </h3>
                        <p class="text-gray-600">専門講師からの詳細なアドバイスとおすすめ改善点</p>
                    </div>

                    <div class="bg-gradient-to-r from-konkatsu-light to-blue-50 p-6 rounded-xl border-l-4 border-konkatsu-secondary">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <i class="fas fa-download text-konkatsu-secondary mr-2"></i>
                            PDF出力対応
                        </h3>
                        <p class="text-gray-600">通知表・卒業証明書をPDFでダウンロード可能</p>
                    </div>

                    @auth
                        <div class="pt-4">
                            <a href="{{ route('mypage.reports') }}" class="w-full bg-konkatsu-secondary text-white py-3 rounded-lg hover:bg-konkatsu-accent transition-colors text-center block">
                                <i class="fas fa-file-alt mr-2"></i>マイページで通知表を確認
                            </a>
                        </div>
                    @else
                        <div class="pt-4">
                            <a href="{{ route('login') }}" class="w-full bg-konkatsu-primary text-white py-3 rounded-lg hover:bg-konkatsu-accent transition-colors text-center block">
                                <i class="fas fa-sign-in-alt mr-2"></i>ログインして通知表を確認
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- CTAセクション -->
    <section class="bg-konkatsu-primary py-20 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-6">今すぐ婚活力診断を始めませんか？</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">
                無料評価で現在のスキルを確認し、あなたに最適な講座・イベントをご提案します。
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
                @auth
                    <a href="{{ route('evaluation.start') }}" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-konkatsu-light transition-colors shadow-lg">
                        <i class="fas fa-clipboard-check mr-3"></i>無料診断スタート
                    </a>
                @else
                    <a href="{{ route('register') }}" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-konkatsu-light transition-colors shadow-lg">
                        <i class="fas fa-user-plus mr-3"></i>無料会員登録で診断開始
                    </a>
                @endauth
                <a href="{{ route('seminars.index') }}" class="bg-white text-konkatsu-primary px-8 py-4 rounded-full font-semibold text-lg hover:bg-konkatsu-light transition-colors shadow-lg">
                    <i class="fas fa-calendar-alt mr-3"></i>講座・イベント一覧
                </a>
            </div>
        </div>
    </section>

    @include('partials.footer')

    <script>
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

        // 評価開始機能
        function startEvaluation() {
            window.location.href = '/evaluation/start';
        }
    </script>
</body>
</html>