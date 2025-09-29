<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        // 将来的にはデータベースから卒業生の声を取得
        $testimonials = [
            [
                'name' => '佐藤 美咲さん',
                'age' => 28,
                'occupation' => '会社員',
                'period' => '3ヶ月',
                'result' => '交際開始',
                'comment' => '講師の方々の丁寧な指導のおかげで、自分の魅力を再発見することができました。特にコミュニケーション講座が役に立ち、自然な会話ができるようになりました。',
                'photo' => null
            ],
            [
                'name' => '田中 健太さん',
                'age' => 32,
                'occupation' => 'エンジニア',
                'period' => '4ヶ月',
                'result' => '結婚決定',
                'comment' => '婚活に対する不安がありましたが、段階的なカリキュラムで無理なくスキルアップできました。プロフィール作成から実際のデートまで、総合的にサポートしていただけました。',
                'photo' => null
            ],
            [
                'name' => '山田 由美さん',
                'age' => 26,
                'occupation' => '看護師',
                'period' => '2ヶ月',
                'result' => '交際開始',
                'comment' => '自分に自信がなかったのですが、講師の方々の温かいサポートで前向きになれました。ファッション講座とメイク講座が特に印象的で、外見も内面も変わることができました。',
                'photo' => null
            ]
        ];
        
        return view('testimonials.index', compact('testimonials'));
    }
}
