# AHM App（Laravel）

動物健康管理システム（AHM）のアプリケーション本体です。  
`../AHM_設計実装計画.md` に基づき、MVPから拡張を見据えた構成で実装しています。

## 1. アプリ概要

### 目的
- 動物個体の健康管理情報を一元化する
- 現場スタッフの勤怠（出勤/退勤）を同じ管理画面で運用する
- 監査ログにより「誰がいつ何を変更したか」を追跡可能にする

### 想定ユーザー
- 管理者
- 一般スタッフ

### 主要機能
- 認証（ログイン/ログアウト）
- ユーザー管理（管理者）
- 動物個体管理（CRUD、検索、一覧）
- 健康記録、投薬/ワクチン、検査結果、通院/処置履歴の登録・参照
- 勤怠管理（出勤/退勤打刻、一覧、CRUD）
- 監査ログ閲覧（管理者）

## 2. 技術スタック
- PHP `^8.3`
- Laravel `^12.0`
- Laravel Sanctum `^4.0`（将来API向け）
- DB: ローカルは SQLite、本番想定は RDS（PostgreSQL 仮置き）

## 3. ディレクトリ構成（抜粋）

```text
app/
  Http/
    Controllers/Web/
    Requests/
  Models/
  Policies/
  Repositories/
  Services/
config/
database/
  migrations/
  seeders/
resources/views/
routes/web.php
```

## 4. 認証・認可・テナント分離
- 認証: Laravelセッション認証
- 認可: Policy + 管理者ミドルウェア
- テナント分離: 業務テーブルで `tenant_id` を保持し、同一テナントのみ参照
- 監査: 作成/更新/削除/打刻操作を監査ログへ記録

## 5. Webルート（主要）
- `GET /login`, `POST /login`, `POST /logout`
- `GET /dashboard`
- `GET|POST /animals`
- `GET|PUT|DELETE /animals/{animal}`
- `GET|POST /animals/{animal}/health-records`
- `GET|POST /animals/{animal}/medication-vaccinations`
- `GET|POST /animals/{animal}/test-results`
- `GET|POST /animals/{animal}/visit-procedures`
- `GET|POST /attendance`
- `GET|PUT|DELETE /attendance/{attendanceRecord}`
- `POST /attendance/clock-in`
- `POST /attendance/clock-out`
- `GET /admin/users`, `POST /admin/users`, `PATCH /admin/users/{user}/status`
- `GET /admin/audit-logs`
- `GET /healthz`

## 6. ローカル起動手順（SQLite）

```bash
cd /Users/ayumuyoshinaga/Desktop/動物/ahm-app
composer install
cp -n .env.example .env
touch database/database.sqlite

sed -i '' \
  -e 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' \
  -e 's|^DB_DATABASE=.*|DB_DATABASE=/Users/ayumuyoshinaga/Desktop/動物/ahm-app/database/database.sqlite|' \
  -e 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' \
  -e 's/^CACHE_STORE=.*/CACHE_STORE=file/' \
  -e 's/^QUEUE_CONNECTION=.*/QUEUE_CONNECTION=sync/' .env

php artisan key:generate
php artisan migrate --seed
php artisan optimize:clear
php artisan serve --host 127.0.0.1 --port 8000
```

### 起動確認
- `http://127.0.0.1:8000/login`
- `http://127.0.0.1:8000/healthz`

### 初期ログイン情報（Seeder）
- 施設コード: `default`
- 管理者: `admin@ahm.local`
- 一般: `staff@ahm.local`
- パスワード: `ChangeMe-StrongPassword-123!`

## 7. 画面一覧
- ログイン
- ダッシュボード
- 動物一覧 / 詳細 / 新規登録 / 編集
- 勤怠一覧 / 新規登録 / 編集
- 監査ログ（管理者）

## 8. API方針
- 現在: 管理画面中心（Web）
- 将来: `/api/v1` を Sanctum で公開（モバイル/外部連携向け）

## 9. テスト方針
- Unit: サービスロジック、業務ルール
- Feature: 認証、認可、主要ユースケース、監査ログ生成
- 実行コマンド:

```bash
./vendor/bin/phpunit tests
```

注記:
- このリポジトリでは `mockery/mockery` が未導入のため、Featureテストが失敗する場合があります。  
  必要に応じて以下を実行してください。

```bash
composer require --dev mockery/mockery
```

## 10. AWSデプロイ方針（Dockerなし）
- 最小: EC2 + RDS + S3 + CloudWatch
- 推奨: ALB + Auto Scaling + Multi-AZ RDS + ElastiCache + SQS + WAF
- 機密情報: `.env` 直書きではなく Secrets Manager / Parameter Store を利用

## 11. セキュリティ方針
- CSRF/XSS/SQLi/認可漏れ対策を前提
- 生SQL連結を禁止
- 機密情報のハードコード禁止
- 監査ログは追記専用運用

## 12. 開発優先順（MVP→拡張）
1. 認証/認可、ユーザー管理、動物管理、監査基盤
2. 健康記録、投薬/ワクチン、検査結果、通院/処置、勤怠
3. アラート、CSV、ダッシュボード拡張
4. API公開（Sanctum）
5. 在庫管理・予約管理など追加機能

## 13. 参照ドキュメント
- 設計実装計画: `../AHM_設計実装計画.md`
