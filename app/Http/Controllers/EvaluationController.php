<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function start()
    {
        $questions = [
            'communication' => [
                '初対面の人との会話で話題に困ることがありますか？',
                '相手の話をしっかりと聞いて理解できていると感じますか？',
                '自分の意見や気持ちを相手に分かりやすく伝えられますか？',
                '相手の気持ちや立場に共感することができますか？',
                'グループでの会話で自然に参加できますか？'
            ],
            'attraction' => [
                '身だしなみに気を使っていますか？',
                '相手に好印象を与える笑顔ができていますか？',
                '適切なマナーや礼儀を心がけていますか？',
                '相手に合わせた話し方や態度を取れますか？',
                '自分の魅力を適切にアピールできますか？'
            ],
            'mindset' => [
                '自分の長所と短所を理解していますか？',
                '結婚に対して明確な目標や希望を持っていますか？',
                '困難な状況でも前向きに取り組めますか？',
                '自分を成長させるために努力していますか？',
                '相手に対して適切な期待値を持っていますか？'
            ],
            'social' => [
                '新しい環境や人間関係に馴染むのは得意ですか？',
                '周囲の人との協調性を保てますか？',
                'チームワークを大切にした行動ができますか？',
                '人とのつながりを大切にしていますか？',
                '社会的なマナーやルールを理解していますか？'
            ]
        ];

        return view('evaluation.start', compact('questions'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        
        // スコア計算（仮実装）
        $scores = [];
        $totalScore = 0;
        
        foreach (['communication', 'attraction', 'mindset', 'social'] as $category) {
            $categoryScore = 0;
            $categoryAnswers = $answers[$category] ?? [];
            
            foreach ($categoryAnswers as $answer) {
                $categoryScore += intval($answer);
            }
            
            // 5問×5点満点 = 25点満点を100点満点に変換し、偏差値風に調整
            $normalizedScore = ($categoryScore / 25) * 100;
            $deviationScore = ($normalizedScore * 0.3) + 40; // 40-70の範囲に調整
            
            $scores[$category] = round($deviationScore);
            $totalScore += $scores[$category];
        }
        
        $averageScore = round($totalScore / 4);
        
        // セッションに結果を保存
        session([
            'evaluation_results' => [
                'total_score' => $averageScore,
                'scores' => $scores,
                'evaluated_at' => now()
            ]
        ]);
        
        return redirect()->route('evaluation.results');
    }

    public function results()
    {
        $results = session('evaluation_results');
        
        if (!$results) {
            return redirect()->route('evaluation.start')
                ->with('error', '評価結果が見つかりません。もう一度評価を行ってください。');
        }
        
        // レベル判定
        $totalScore = $results['total_score'];
        if ($totalScore >= 65) {
            $level = '結婚相談所入会準備レベル: 十分';
            $levelClass = 'success';
        } elseif ($totalScore >= 55) {
            $level = '結婚相談所入会準備レベル: もう少し';
            $levelClass = 'warning';
        } else {
            $level = '結婚相談所入会準備レベル: 要改善';
            $levelClass = 'danger';
        }
        
        // 改善点とおすすめ講座
        $recommendations = $this->getRecommendations($results['scores']);
        
        return view('evaluation.results', compact('results', 'level', 'levelClass', 'recommendations'));
    }
    
    private function getRecommendations($scores)
    {
        $recommendations = [];
        
        if ($scores['communication'] < 60) {
            $recommendations[] = [
                'title' => '会話力向上セミナー',
                'reason' => 'コミュニケーション力の向上が必要です',
                'link' => route('seminars.show', 1)
            ];
        }
        
        if ($scores['attraction'] < 60) {
            $recommendations[] = [
                'title' => '第一印象改善講座',
                'reason' => '魅力度・第一印象の向上をおすすめします',
                'link' => route('seminars.show', 2)
            ];
        }
        
        if ($scores['social'] < 60) {
            $recommendations[] = [
                'title' => '婚活パーティー練習会',
                'reason' => '実践的な社交スキルを身につけましょう',
                'link' => route('seminars.show', 3)
            ];
        }
        
        return $recommendations;
    }
}
