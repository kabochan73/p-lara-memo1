# quick memo 基本設計・アーキテクチャ設計

## 01 技術バージョン

| 技術 | バージョン | 決定状況 |
| --- | --- | --- |
| PHP | 8.5系 | 採用 |
| Laravel | 13系 | 採用 |
| Blade | Laravel 13に同梱 | 採用 |
| Tailwind CSS | 4系 | 採用 |
| MySQL | 8.4 LTS | 採用 |

開発環境はDockerに統一する。PHP・ComposerによるLaravelの実行と依存関係管理、Node.js・npmによるTailwind CSSのビルド、MySQLによるデータ保存をDocker内で行う。

## 02 ディレクトリ構成

リポジトリ直下にLaravelを配置し、標準のディレクトリ構成を使う。

| 配置先 | 置くもの |
| --- | --- |
| `app/` | コントローラー、モデルなどのアプリ処理 |
| `routes/` | URLと処理の対応 |
| `resources/` | Bladeテンプレート、CSS、JavaScript |
| `database/` | テーブルを作成・変更するマイグレーション |
| `tests/` | 自動テスト |
| `doc/` | 設計書とUIモックアップ |
| `compose.yaml` | リポジトリ直下に置くDocker Composeのサービス構成 |
| `docker/` | 各コンテナのビルド設定 |

Bladeコンポーネントは `resources/views/components/` の下で用途別に分ける。認証用は `auth/`、メモ用は `notes/`、カテゴリー用は `categories/`、複数の機能で使うものは `shared/` に置く。たとえば `components/notes/card.blade.php` は `<x-notes.card>` で呼び出す。

## 03 責務分離

| 担当 | 役割 |
| --- | --- |
| ルート | リクエストを受け付けるURLと、呼び出す処理を決める |
| Form Request | タイトルの必須・文字数など、入力ルールを確認する |
| Policy | メモやカテゴリーを閲覧・操作できるユーザーか確認する |
| コントローラー | 検証済みの入力を使って処理を進め、画面表示や遷移を返す |
| Eloquentモデル | メモと利用者・カテゴリーの関係を定義し、データの読み書きを担う |
| Blade | フォーム、メモカード、エラーなどを画面に表示する |

具体的なクラス名やメソッドは、アプリケーション設計で決める。

## 04 ライブラリ選定

登録・ログイン画面はBladeで構成し、ログイン状態の管理にはLaravel標準のセッション認証を使う。初版の認証はLaravelの標準機能で構成する。

## 05 コーディング規約

| 項目 | ルール |
| --- | --- |
| クラス名 | `NoteController` のように、各単語の先頭を大文字にする |
| メソッド名・変数名 | `storeNote`、`$categoryId` のように、先頭は小文字にし、2語目以降の先頭を大文字にする |
| PHPの整形 | Laravel Pintの既定設定にそろえる |
| テストメソッド名 | `test_同じメールアドレスは登録できない` のように、`test_` に続けて確認する振る舞いを日本語で書く |

## 06 環境変数設計

| 設定 | 方針 |
| --- | --- |
| アプリ | `APP_ENV=local` とし、`APP_URL` にChromeから開くローカルURLを設定する |
| DB接続 | `DB_HOST` はDocker Compose上のMySQLのサービス名、`DB_PORT` はコンテナ側の `3306` を使う。DB名・ユーザー名・パスワードも環境変数で渡す |
| ファイル管理 | `.env.example` に設定項目とサンプル値を置く。実際のパスワードや `APP_KEY` はローカルの `.env` に置き、Gitの管理対象から外す |
