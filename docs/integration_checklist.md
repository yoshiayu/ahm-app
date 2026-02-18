# Laravel統合作業チェックリスト

このディレクトリはLaravel本体未同梱のため、既存Laravelプロジェクトへ統合する前提です。

## 1. 依存導入
- `composer.json` の依存を既存プロジェクトへ反映
- `composer install`

## 2. プロバイダ登録
- `config/app.php` の `providers` に以下を追加
  - `App\\Providers\\AppServiceProvider::class`
  - `App\\Providers\\AuthServiceProvider::class`

## 3. ミドルウェア登録
- `app/Http/Kernel.php` の `$routeMiddleware` に追加
  - `'set.tenant' => App\\Http\\Middleware\\SetCurrentTenant::class`
  - `'admin' => App\\Http\\Middleware\\EnsureAdmin::class`
- ルートは `auth + set.tenant` で保護

## 4. ルーティング反映
- `routes/web.php` を統合
- 認証基盤（Breeze/Fortify等）導入済みであることを確認

## 5. マイグレーション
```bash
php artisan migrate
```

## 6. テスト
```bash
php artisan test
```

## 7. 確認観点
- テナント跨ぎ参照が発生しない
- 監査ログが登録/更新/削除/打刻で記録される
- 出退勤の順序制約（出勤なし退勤不可、同日重複不可）が有効
