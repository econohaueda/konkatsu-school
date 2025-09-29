@extends('layouts.app')

@section('title', '会社概要 | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">会社概要</h1>
            <p class="text-gray-600 text-lg">
                私たちの想いと会社情報をご紹介いたします
            </p>
        </div>

        <!-- Company Mission -->
        <div class="bg-gradient-to-r from-pink-500 to-rose-600 rounded-lg p-8 mb-12 text-white text-center">
            <h2 class="text-2xl font-bold mb-4">私たちのミッション</h2>
            <p class="text-lg leading-relaxed">
                「真剣に結婚を考える全ての方に、理想のパートナーとの出会いを実現していただく」<br>
                これが私たち婚活教習所の使命です。<br><br>
                単なるマッチングサービスではなく、一人ひとりの魅力を最大限に引き出し、<br>
                持続可能な幸せな関係を築くためのスキルを身につけていただくことで、<br>
                真の意味での「結婚成功」をサポートいたします。
            </p>
        </div>

        <!-- Company Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-12">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">会社情報</h2>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <table class="w-full">
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900 w-1/3">会社名</td>
                            <td class="py-3 text-gray-700">株式会社ハッピーマリッジ</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">代表取締役</td>
                            <td class="py-3 text-gray-700">田中 幸子</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">設立</td>
                            <td class="py-3 text-gray-700">2018年4月1日</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">資本金</td>
                            <td class="py-3 text-gray-700">1,000万円</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">従業員数</td>
                            <td class="py-3 text-gray-700">25名（2025年4月現在）</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">事業内容</td>
                            <td class="py-3 text-gray-700">婚活教育事業<br>結婚相談所運営<br>婚活イベント企画・運営</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-medium text-gray-900">許可・登録</td>
                            <td class="py-3 text-gray-700">結婚相手紹介サービス業認定<br>（第12345号）</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">アクセス情報</h2>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <table class="w-full">
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900 w-1/3">本社所在地</td>
                            <td class="py-3 text-gray-700">〒100-0001<br>東京都千代田区千代田1-1-1<br>千代田ビル10階</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">TEL</td>
                            <td class="py-3 text-gray-700">03-1234-5678</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">FAX</td>
                            <td class="py-3 text-gray-700">03-1234-5679</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">Email</td>
                            <td class="py-3 text-gray-700">info@marriage-school.jp</td>
                        </tr>
                        <tr class="border-b border-gray-200">
                            <td class="py-3 font-medium text-gray-900">営業時間</td>
                            <td class="py-3 text-gray-700">平日 10:00～19:00<br>土日 10:00～17:00</td>
                        </tr>
                        <tr>
                            <td class="py-3 font-medium text-gray-900">定休日</td>
                            <td class="py-3 text-gray-700">祝日・年末年始<br>（夏季休業あり）</td>
                        </tr>
                    </table>
                </div>

                <div class="mt-6 bg-gray-100 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">交通アクセス</h3>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li>• JR東京駅 徒歩5分</li>
                        <li>• 地下鉄大手町駅 徒歩3分</li>
                        <li>• 地下鉄二重橋前駅 徒歩7分</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CEO Message -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">代表メッセージ</h2>
            <div class="flex flex-col md:flex-row items-start gap-8">
                <div class="md:w-1/3 text-center">
                    <div class="w-32 h-32 rounded-full bg-gradient-to-br from-pink-400 to-rose-500 mx-auto mb-4 flex items-center justify-center">
                        <svg class="h-16 w-16 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900">田中 幸子</h3>
                    <p class="text-gray-600 text-sm">代表取締役</p>
                </div>
                <div class="md:w-2/3">
                    <p class="text-gray-700 leading-relaxed mb-4">
                        私自身も20代後半から30代前半にかけて婚活に悩んだ経験があります。当時はまだ婚活という言葉も一般的ではなく、どのように理想のパートナーと出会えば良いのか分からず、多くの失敗を重ねました。
                    </p>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        その経験を通じて気づいたのは、「出会いの場」だけを提供されても、自分自身が魅力的でなければ、また適切なコミュニケーション技術を持っていなければ、良い関係は築けないということでした。
                    </p>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        婚活教習所は、そんな過去の私と同じような悩みを持つ方々に、実践的で効果的な婚活スキルを身につけていただくために設立いたしました。これまでに2,000名以上の方々の婚活をサポートし、多くの幸せなカップルを見届けてきました。
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        一人でも多くの方に、素敵なパートナーとの出会いと、幸せな結婚生活を実現していただけるよう、スタッフ一同全力でサポートしてまいります。
                    </p>
                </div>
            </div>
        </div>

        <!-- Company History -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">沿革</h2>
            <div class="space-y-6">
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2018年</div>
                    <div class="text-gray-700">株式会社ハッピーマリッジ設立、婚活教習所事業開始</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2019年</div>
                    <div class="text-gray-700">オンライン講座サービス開始、受講者数1,000名突破</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2020年</div>
                    <div class="text-gray-700">個別コンサルティングサービス拡充、大阪支社開設</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2021年</div>
                    <div class="text-gray-700">VIPプラン開始、成婚率70%達成</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2022年</div>
                    <div class="text-gray-700">名古屋支社開設、累計受講者数5,000名突破</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2023年</div>
                    <div class="text-gray-700">結婚相談所事業開始、婚活アプリとの連携サービス開始</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2024年</div>
                    <div class="text-gray-700">福岡支社開設、AI婚活診断サービス開始</div>
                </div>
                <div class="flex">
                    <div class="flex-shrink-0 w-24 font-bold text-pink-600">2025年</div>
                    <div class="text-gray-700">新オフィスに移転、サービス拡充により従業員25名体制に</div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-pink-50 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-pink-600 mb-2">2,000+</div>
                <div class="text-gray-700 font-medium">累計受講者数</div>
            </div>
            <div class="bg-pink-50 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-pink-600 mb-2">78%</div>
                <div class="text-gray-700 font-medium">6ヶ月以内交際率</div>
            </div>
            <div class="bg-pink-50 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-pink-600 mb-2">45%</div>
                <div class="text-gray-700 font-medium">1年以内成婚率</div>
            </div>
            <div class="bg-pink-50 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-pink-600 mb-2">4.8</div>
                <div class="text-gray-700 font-medium">満足度評価</div>
            </div>
        </div>

        <!-- Certifications -->
        <div class="bg-gray-50 rounded-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">認定・加盟団体</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg p-4 flex items-center">
                    <div class="w-16 h-16 bg-pink-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">結婚相手紹介サービス業協会</h3>
                        <p class="text-sm text-gray-600">正会員</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 flex items-center">
                    <div class="w-16 h-16 bg-pink-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">日本ライフデザインカウンセラー協会</h3>
                        <p class="text-sm text-gray-600">認定団体</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 flex items-center">
                    <div class="w-16 h-16 bg-pink-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">個人情報保護対策推進協会</h3>
                        <p class="text-sm text-gray-600">プライバシーマーク認定</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 flex items-center">
                    <div class="w-16 h-16 bg-pink-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="h-8 w-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">東京商工会議所</h3>
                        <p class="text-sm text-gray-600">正会員</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection