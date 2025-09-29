<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>予約確認</title>
    <style>
        body { font-family: 'Hiragino Sans', 'ヒラギノ角ゴシック Pro', 'Yu Gothic', 'メイリオ', sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #3b82f6; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; background-color: #f9fafb; }
        .info-box { background-color: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 14px; }
        .btn { display: inline-block; background-color: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; vertical-align: top; }
        .label { font-weight: bold; width: 120px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>【予約確認】セミナーのご予約ありがとうございます</h1>
        </div>
        
        <div class="content">
            <p>{{ $booking->name }}様</p>
            
            <p>この度は、セミナーにお申し込みいただき、誠にありがとうございます。<br>
            以下の内容でご予約を承りました。</p>
            
            <div class="info-box">
                <h2 style="margin-top: 0;">📅 セミナー詳細</h2>
                <table>
                    <tr>
                        <td class="label">セミナー名：</td>
                        <td>{{ $seminar->title }}</td>
                    </tr>
                    <tr>
                        <td class="label">開催日時：</td>
                        <td>{{ $schedule->start_datetime->format('Y年m月d日（D）H:i') }} - {{ $schedule->end_datetime->format('H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="label">会場：</td>
                        <td>{{ $venue->name }}<br>{{ $venue->address }}</td>
                    </tr>
                    <tr>
                        <td class="label">講師：</td>
                        <td>{{ $instructor->name }}</td>
                    </tr>
                    <tr>
                        <td class="label">所要時間：</td>
                        <td>{{ $seminar->duration_minutes }}分</td>
                    </tr>
                </table>
            </div>
            
            <div class="info-box">
                <h2 style="margin-top: 0;">👤 お客様情報</h2>
                <table>
                    <tr>
                        <td class="label">予約番号：</td>
                        <td><strong>{{ $booking->booking_number }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">お名前：</td>
                        <td>{{ $booking->name }}</td>
                    </tr>
                    <tr>
                        <td class="label">メールアドレス：</td>
                        <td>{{ $booking->email }}</td>
                    </tr>
                    @if($booking->phone)
                    <tr>
                        <td class="label">電話番号：</td>
                        <td>{{ $booking->phone }}</td>
                    </tr>
                    @endif
                    @if($booking->company)
                    <tr>
                        <td class="label">会社名：</td>
                        <td>{{ $booking->company }}</td>
                    </tr>
                    @endif
                    @if($booking->special_requests)
                    <tr>
                        <td class="label">特別な要望：</td>
                        <td>{{ $booking->special_requests }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            
            <div class="info-box">
                <h2 style="margin-top: 0;">📋 当日のご案内</h2>
                <ul>
                    <li>開始時刻の15分前までに受付をお済ませください</li>
                    <li>筆記用具をご持参ください</li>
                    @if($seminar->materials)
                        @foreach($seminar->materials as $material)
                        <li>{{ $material }}</li>
                        @endforeach
                    @endif
                    <li>会場への地図・アクセス方法は添付のカレンダーファイル（.ics）をご確認ください</li>
                </ul>
            </div>
            
            @if($seminar->prerequisites && count($seminar->prerequisites) > 0)
            <div class="info-box">
                <h2 style="margin-top: 0;">⚠️ 事前準備</h2>
                <p>以下の知識・準備をお願いいたします：</p>
                <ul>
                    @foreach($seminar->prerequisites as $prerequisite)
                    <li>{{ $prerequisite }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('seminars.show', $seminar) }}" class="btn">セミナー詳細ページを見る</a>
            </div>
            
            <div class="info-box">
                <h2 style="margin-top: 0;">📞 お問い合わせ</h2>
                <p>ご質問やご不明な点がございましたら、お気軽にお問い合わせください。</p>
                <p>
                    <strong>セミナー管理システム</strong><br>
                    メール：info@example.com<br>
                    電話：03-1234-5678（平日 9:00-18:00）
                </p>
            </div>
        </div>
        
        <div class="footer">
            <p>当日お会いできることを楽しみにしております。</p>
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #ddd;">
            <p>&copy; {{ date('Y') }} セミナー管理システム</p>
        </div>
    </div>
</body>
</html>