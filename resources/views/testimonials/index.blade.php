@extends('layouts.base')

@section('title', '卒業生の声 | 婚活教習所')

@section('main-class', 'bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen')

@push('styles')
<style>
    .testimonial-card {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    }
    .testimonial-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .quote-icon {
        color: #3b82f6;
        opacity: 0.3;
    }
</style>
@endpush

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- ページヘッダー -->
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-blue-800 mb-4">卒業生の声</h1>
            <p class="text-xl text-blue-600 max-w-3xl mx-auto leading-relaxed">
                婚活教習所で学んだ先輩たちの成功体験をご紹介します。<br>
                皆さんの実体験から、あなたも婚活成功のヒントを見つけてください。
            </p>
        </div>

        <!-- 成果統計 -->
        <div class="grid md:grid-cols-4 gap-6 mb-16">
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">92%</div>
                <div class="text-gray-600">成婚率</div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">3.2ヶ月</div>
                <div class="text-gray-600">平均交際期間</div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">1,240名</div>
                <div class="text-gray-600">累計卒業生数</div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">4.8</div>
                <div class="text-gray-600">満足度評価</div>
            </div>
        </div>

        <!-- 卒業生の声一覧 -->
        <div class="space-y-8 mb-16">
            @foreach($testimonials as $index => $testimonial)
                <div class="testimonial-card rounded-2xl shadow-lg overflow-hidden">
                    <div class="md:flex">
                        <!-- 写真部分 -->
                        <div class="md:w-1/4 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center p-8">
                            @if($testimonial['photo'])
                                <img src="{{ $testimonial['photo'] }}" alt="{{ $testimonial['name'] }}" 
                                     class="w-32 h-32 rounded-full object-cover">
                            @else
                                <div class="w-32 h-32 bg-blue-300 rounded-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <!-- コンテンツ部分 -->
                        <div class="md:w-3/4 p-8">
                            <!-- クオートアイコン -->
                            <svg class="quote-icon w-12 h-12 mb-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h4v10h-10z"/>
                            </svg>
                            
                            <!-- 体験談 -->
                            <p class="text-gray-700 text-lg leading-relaxed mb-6">
                                {{ $testimonial['comment'] }}
                            </p>
                            
                            <!-- 基本情報と結果 -->
                            <div class="border-t border-gray-200 pt-6">
                                <div class="flex flex-wrap items-center justify-between">
                                    <div class="flex items-center space-x-6 mb-4 md:mb-0">
                                        <div>
                                            <div class="font-bold text-blue-800 text-lg">{{ $testimonial['name'] }}</div>
                                            <div class="text-gray-600">{{ $testimonial['age'] }}歳 / {{ $testimonial['occupation'] }}</div>
                                        </div>
                                        <div class="border-l border-gray-300 pl-6">
                                            <div class="text-sm text-gray-500">受講期間</div>
                                            <div class="font-medium text-gray-700">{{ $testimonial['period'] }}</div>
                                        </div>
                                    </div>
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-full font-bold shadow-lg">
                                        {{ $testimonial['result'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- よくある質問セクション -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
            <h2 class="text-2xl font-bold text-blue-800 mb-8 text-center">よくあるご質問</h2>
            <div class="space-y-6">
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-bold text-blue-700 mb-2">Q. 本当に結婚できますか？</h3>
                    <p class="text-gray-700">A. 個人差はありますが、当教習所の卒業生の92%が1年以内に成婚されています。段階的なカリキュラムと個別サポートにより、確実にスキルアップしていただけます。</p>
                </div>
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-bold text-blue-700 mb-2">Q. どのくらいの期間が必要ですか？</h3>
                    <p class="text-gray-700">A. 平均的な受講期間は3-4ヶ月です。お客様のペースに合わせて調整可能で、短期集中コースや長期サポートコースもご用意しています。</p>
                </div>
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-bold text-blue-700 mb-2">Q. 年齢制限はありますか？</h3>
                    <p class="text-gray-700">A. 20代から50代まで幅広い年代の方にご利用いただいています。年齢に応じた最適なカリキュラムをご提案いたします。</p>
                </div>
            </div>
        </div>

        <!-- CTAセクション -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">あなたも成功の仲間入りをしませんか？</h2>
            <p class="text-blue-100 mb-8 text-lg leading-relaxed">
                先輩たちのように、理想のパートナーとの出会いを実現しましょう。<br>
                まずは無料相談から始めてみませんか？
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