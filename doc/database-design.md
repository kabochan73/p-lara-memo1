# quick memo データベース設計

## 01 DB選定

Docker上でMySQL 8.4 LTSを使用する。

| 項目 | 方針 |
| --- | --- |
| 保存するデータ | アカウント・メモ・カテゴリーを、アプリ用の1つのデータベースに保存する |
| ストレージエンジン | 外部キーを使える `InnoDB` を使用する |
| 文字セット | 日本語や絵文字を保存できる `utf8mb4` を使用する |

## 02 エンティティ抽出

| エンティティ | 管理するもの |
| --- | --- |
| ユーザー | 登録したアカウント。メモとカテゴリーの持ち主 |
| メモ | ユーザーが書いたタイトルと本文 |
| カテゴリー | ユーザーが作成し、メモの分類に使う名前付きのまとまり |

「未分類」は、メモにカテゴリーが設定されていない状態として扱う。

## 03 ER図

```mermaid
erDiagram
    users ||--o{ notes : "所有する"
    users ||--o{ categories : "所有する"
    categories o|--o{ notes : "分類する"

    users {
        bigint id PK
        varchar email
        varchar password "ハッシュを保存"
        timestamp created_at
        timestamp updated_at
    }

    notes {
        bigint id PK
        bigint user_id FK "持ち主"
        bigint category_id FK "未分類はNULL"
        varchar title "必須"
        text body "任意"
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        bigint user_id FK "持ち主"
        varchar name "同じユーザー内で重複不可"
        timestamp created_at
        timestamp updated_at
    }
```

メモとカテゴリーには持ち主が1人いる。メモには、持ち主が所有するカテゴリーを最大1件設定できる。カラムの長さや外部キーの具体的な構成は、後続の項目で定義する。

## 04 テーブル定義

| テーブル名 | 1行が表すもの | 保存する情報 |
| --- | --- | --- |
| `users` | 登録アカウント1件 | メールアドレス、パスワードハッシュ |
| `notes` | メモ1件 | 持ち主、タイトル、本文、設定したカテゴリー |
| `categories` | ユーザーが作成したカテゴリー1件 | 持ち主、カテゴリー名 |

## 05 カラム定義

| テーブル | カラム | 型 | NULL |
| --- | --- | --- | --- |
| 共通 | `id` | `BIGINT UNSIGNED` | 不可 |
| 共通 | `created_at`、`updated_at` | `TIMESTAMP` | 不可 |
| `users` | `email`、`password` | `VARCHAR(255)` | 不可 |
| `notes` | `user_id` | `BIGINT UNSIGNED` | 不可 |
| `notes` | `category_id` | `BIGINT UNSIGNED` | 可 |
| `notes` | `title` | `VARCHAR(100)` | 不可 |
| `notes` | `body` | `TEXT` | 可 |
| `categories` | `user_id` | `BIGINT UNSIGNED` | 不可 |
| `categories` | `name` | `VARCHAR(30)` | 不可 |

- 未分類のメモは `category_id` を `NULL` にする。
- 本文が空の場合は `body` を `NULL` にする。最大5,000文字の制限はアプリ側で検証する。
- `password` にはパスワードハッシュを保存する。

## 06 主キー設計

`users`、`notes`、`categories` の主キーは、それぞれ単独の `id` とする。新規行の `id` はMySQLの `AUTO_INCREMENT` で採番する。

## 07 外部キー設計

| 参照元 | 参照先 | 保証すること |
| --- | --- | --- |
| `notes.user_id` | `users.id` | メモの持ち主が存在する |
| `categories.user_id` | `users.id` | カテゴリーの持ち主が存在する |
| `notes (user_id, category_id)` | `categories (user_id, id)` | メモに設定するカテゴリーが存在し、持ち主がメモと一致する |

`categories (user_id, id)` には、複合外部キーから参照するための一意制約を設定する。未分類のメモでは `category_id` が `NULL` になり、カテゴリーの参照は不要になる。メモの持ち主は `notes.user_id` の外部キーで引き続き確認する。

## 08 制約設計

| 対象 | 制約 |
| --- | --- |
| メールアドレス | `users` に `UNIQUE (email)` を設定し、同じメールアドレスの複数登録を防ぐ |
| カテゴリー名 | `categories` に `UNIQUE (user_id, name)` を設定し、同じユーザー内での名前の重複を防ぐ。別のユーザーは同じ名前を使用できる |
| メモのタイトル | 同じタイトルで複数のメモを作成できる |

カテゴリーの作成・改名で名前が重複した場合は、名前の入力欄の近くにエラーを表示する。

## 09 正規化

- カテゴリー名は `categories.name` に保存する。メモはカテゴリーIDで参照し、カテゴリーの改名時はカテゴリーの行だけを更新する。
- `notes.user_id` でメモの持ち主を管理する。未分類でも持ち主を特定でき、カテゴリーを設定した場合は複合外部キーで持ち主の一致を保証する。

## 10 インデックス設計

| テーブル | インデックス | 用途 |
| --- | --- | --- |
| `notes` | `(user_id, updated_at)` | ユーザーのメモ全件を更新が新しい順に表示する |
| `notes` | `(user_id, category_id, updated_at)` | カテゴリーまたは未分類で絞り込み、更新が新しい順に表示する |

`(user_id, category_id, updated_at)` の先頭2列は、カテゴリーへの複合外部キーにも使う。

## 11 トランザクション設計

- カテゴリーへの複合外部キーに `ON DELETE CASCADE` を設定する。カテゴリーの削除と所属メモの削除は1回の削除操作で行い、失敗した場合は両方とも残る。
- メモ1件の保存やカテゴリー名の変更など、DBへの書き込みが1回で完結する操作は、その1回を処理単位とする。

## 12 排他的制御設計

- 同じメモを複数のタブから編集した場合は、最後に正常に保存された内容を採用する。
- すでに削除されたメモを別のタブから保存しようとした場合は、「ページが見つかりません」と表示する。

## 13 削除方針

初版では、確認後に対象のデータをDBから物理削除する。アプリからの復元機能は設けない。

| 対象 | 削除時の動作 |
| --- | --- |
| メモ | 確認後、対象のメモ1件を削除する |
| カテゴリー | 所属メモも削除されることを表示し、確認後にカテゴリーと所属メモをまとめて削除する |
