# セミナー管理システム - 起動手順

## 環境要件
- PHP 8.2+
- Composer
- Node.js
- MySQL または SQLite

## セットアップ手順

1. 依存パッケージをインストール
```bash
composer install
```

2. 環境変数ファイルをコピー
```bash
copy .env.example .env
```

3. アプリケーションキーを生成
```bash
php artisan key:generate
```

4. データベースマイグレーション実行
```bash
php artisan migrate
```

5. サンプルデータを投入
```bash
php artisan db:seed
```

6. フロントエンドアセットをビルド
```bash
npm install
npm run dev
```

7. 開発サーバーを起動
```bash
php artisan serve
```

## アクセスURL

開発サーバー起動後、以下のURLでテストできます：

### メインページ
- **トップページ**: http://localhost:8000/
- **セミナー一覧**: http://localhost:8000/seminars
- **日程一覧**: http://localhost:8000/schedules
- **参加者の声**: http://localhost:8000/voices
- **講師紹介**: http://localhost:8000/instructors

### 静的ページ
- **料金・流れ**: http://localhost:8000/price
- **よくある質問**: http://localhost:8000/faq
- **会社概要**: http://localhost:8000/company

### 予約フローのテスト
1. http://localhost:8000/schedules で日程を選択
2. 「予約する」ボタンをクリック
3. http://localhost:8000/book/{schedule_id} で予約フォーム
4. 予約完了後、http://localhost:8000/booking-success/{booking_number} で完了画面

### ICSファイルのテスト
- http://localhost:8000/ics/schedules/{schedule_id}.ics

## データベース確認

サンプルデータが正しく投入されているか確認：
```bash
php artisan tinker
```

Tinkerで以下を実行：
```php
// セミナー数を確認
App\Models\Seminar::count();

// スケジュール数を確認  
App\Models\Schedule::count();

// 講師数を確認
App\Models\Instructor::count();
```

## トラブルシューティング

### 1. 権限エラー
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 2. データベース接続エラー
.envファイルのデータベース設定を確認

### 3. アセットが読み込まれない
```bash
npm run build
```

### 4. メール送信テスト
.envファイルで `MAIL_MAILER=log` に設定されているため、
送信されたメールは `storage/logs/laravel.log` で確認できます。