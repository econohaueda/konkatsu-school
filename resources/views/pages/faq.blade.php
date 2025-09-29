@extends('layouts.app')

@section('title', 'よくある質問 | 婚活教習所')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">よくある質問</h1>
            <p class="text-gray-600 text-lg">
                婚活教習所についてよくいただくご質問にお答えします。<br>
                こちらで解決しないご質問がございましたら、お気軽にお問い合わせください。
            </p>
        </div>

        <!-- FAQ Categories -->
        <div class="mb-8">
            <div class="flex flex-wrap justify-center gap-4">
                <button class="px-4 py-2 bg-pink-600 text-white rounded-lg font-medium" onclick="showCategory('all')">
                    全て
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300" onclick="showCategory('service')">
                    サービスについて
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300" onclick="showCategory('lesson')">
                    講座について
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300" onclick="showCategory('payment')">
                    料金・支払い
                </button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300" onclick="showCategory('booking')">
                    予約について
                </button>
            </div>
        </div>

        <!-- FAQ Items -->
        <div class="space-y-6">
            <!-- Service Questions -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="service">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">婚活教習所とはどのようなサービスですか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>婚活教習所は、結婚を真剣に考える方々に向けた専門的な婚活サポートサービスです。経験豊富なコンサルタントが、コミュニケーション術、ファッション、プロフィール作成など、婚活に必要なスキルを実践的に指導します。単なる出会いの場の提供ではなく、あなた自身の魅力を最大限に引き出し、理想のパートナーとの出会いをサポートする教育サービスです。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="service">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">どのような方が利用していますか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>20代後半から40代の真剣に結婚を考えている方々にご利用いただいています。職業は様々で、会社員、公務員、医師、看護師、教師、自営業の方など幅広い職種の方がいらっしゃいます。婚活初心者の方から、これまでうまくいかなかった経験をお持ちの方まで、様々な状況の方にお越しいただいています。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="service">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="div justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">成功率はどのくらいですか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>プレミアムプラン以上をご利用の会員様の約78%が6ヶ月以内に交際に発展し、約45%が1年以内に成婚に至っています（2024年実績）。ただし、成功率は個人の努力や状況によって異なりますので、参考値としてお考えください。私たちは一人ひとりに最適なサポートを提供し、成功に向けて全力でサポートいたします。</p>
                    </div>
                </div>
            </div>

            <!-- Lesson Questions -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="lesson">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">講座はどのような内容ですか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>講座は実践的な内容を中心に構成されています。主な内容として、効果的なコミュニケーション術、第一印象を良くする方法、プロフィール写真の撮り方、デート時のマナー、ファッション・メイクアドバイス、心理学を活用した相手の心を掴む技術などがあります。座学だけでなく、ロールプレイやグループワークも取り入れ、実際の場面で活用できるスキルを身につけます。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="lesson">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">初心者でも大丈夫ですか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>はい、もちろんです。むしろ初心者の方にこそご利用いただきたいサービスです。基礎講座では婚活の基本的な知識から丁寧にお教えしますし、レベル別に講座を設けているため、ご自身のペースで学んでいただけます。講師も初心者の方の気持ちをよく理解しており、分からないことがあればいつでも質問していただけます。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="lesson">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">講座の時間はどのくらいですか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>基本的な講座は120分（2時間）となっています。休憩時間も含まれており、集中して学習していただける時間設計にしています。特別講座や個別コンサルティングについては、内容により時間が異なります。詳細は各講座のページでご確認いただけます。</p>
                    </div>
                </div>
            </div>

            <!-- Payment Questions -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="payment">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">料金の支払い方法を教えてください。</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>単発講座は、クレジットカード（VISA、MasterCard、JCB、AMEX）、銀行振込、PayPayでのお支払いが可能です。月額プランはクレジットカードのみとなります。分割払いをご希望の場合は、クレジットカード会社の分割サービスをご利用ください。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="payment">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">返金保証はありますか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>講座開始から7日以内であれば、理由を問わず全額返金いたします。ただし、月額プランの場合は初月のみが対象となります。返金をご希望の場合は、お客様サポートまでご連絡ください。返金手数料として一律500円を差し引かせていただきます。</p>
                    </div>
                </div>
            </div>

            <!-- Booking Questions -->
            <div class="faq-item bg-white rounded-lg shadow-md" data-category="booking">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">予約のキャンセルはできますか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>講座開始の24時間前まででしたら、無料でキャンセル・日程変更が可能です。24時間を切った場合は、キャンセル料として受講料の50%をいただきます。当日キャンセルの場合は受講料の100%となりますので、ご注意ください。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="booking">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="div justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">オンラインでも受講できますか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>はい、一部の講座はオンラインでも受講いただけます。ZoomやTeamsを使用して、対面講座と同様の内容を提供しています。ただし、実習やロールプレイが中心の講座は対面のみとなります。各講座の詳細ページでオンライン対応の有無をご確認ください。</p>
                    </div>
                </div>
            </div>

            <div class="faq-item bg-white rounded-lg shadow-md" data-category="booking">
                <div class="p-6 cursor-pointer" onclick="toggleFaq(this)">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900 text-lg">定員に達した講座に参加する方法はありますか？</h3>
                        <svg class="h-6 w-6 text-gray-500 transform transition-transform faq-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                    <div class="mt-4 text-gray-700 hidden faq-content">
                        <p>キャンセル待ちを承っております。満席の講座でも「キャンセル待ち登録」ボタンからお申し込みいただけます。キャンセルが出次第、登録順にご連絡いたします。また、人気の講座は追加開催を検討いたしますので、お気軽にお問い合わせください。</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="mt-16 bg-pink-50 rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">他にご質問はありませんか？</h2>
            <p class="text-gray-700 mb-6">
                こちらで解決しない疑問やご不明な点がございましたら、<br>
                お気軽にお問い合わせください。専門スタッフが丁寧にお答えいたします。
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="tel:0120-123-456" 
                   class="inline-flex items-center px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors font-medium">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    電話で相談する
                </a>
                <a href="mailto:info@marriage-school.jp" 
                   class="inline-flex items-center px-6 py-3 bg-white text-pink-600 border-2 border-pink-600 rounded-lg hover:bg-pink-50 transition-colors font-medium">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    メールで問い合わせ
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleFaq(element) {
    const content = element.querySelector('.faq-content');
    const arrow = element.querySelector('.faq-arrow');
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        arrow.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        arrow.style.transform = 'rotate(0deg)';
    }
}

function showCategory(category) {
    const items = document.querySelectorAll('.faq-item');
    const buttons = document.querySelectorAll('button[onclick^="showCategory"]');
    
    // Reset button styles
    buttons.forEach(btn => {
        btn.classList.remove('bg-pink-600', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    
    // Highlight active button
    event.target.classList.remove('bg-gray-200', 'text-gray-700');
    event.target.classList.add('bg-pink-600', 'text-white');
    
    // Show/hide items
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endpush
@endsection