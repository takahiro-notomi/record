# RECORD ― はじめて自作したログイン・セッション・自動ログイン

フレームワークを使わず、PHP と MySQL だけで組んだ認証のしくみです。
「一度ログインしたら、ブラウザを閉じても 1 週間はログインしたまま」を、
**セッション** と **Cookie＋トークン** の 2 段構えで実現しています。

- 初めて動いた日：2025-05-11（コミット「singin/login/sesstion implemented」）
- 使った技術：PHP 8.2（Apache）／ MySQL 8.0 ／ PDO ／ Docker Compose
- できること：新規登録、ログイン、自動ログイン、ログイン中ユーザーのプロフィール表示

---

## 画面

**新規登録**（`singin.php`）と **ログイン**（`login.php`）

<p>
  <img src="docs/images/signup.png" alt="新規登録画面。ユーザー名・メールアドレス・パスワードの入力欄と登録ボタン" width="49%">
  <img src="docs/images/login.png" alt="ログイン画面。メールアドレス・パスワードの入力欄とログインボタン" width="49%">
</p>

**ホーム**（`home.php`）：ログイン中のユーザーの名前とメールアドレスを表示する

<img src="docs/images/home.png" alt="ホーム画面。アイコン・名前・メールアドレスと、設定・プロフィール編集のボタン" width="70%">

「設定」「プロフィールを編集」のボタンは見た目だけで、中身はまだありません。

### 画面の移り変わり

```mermaid
flowchart LR
    S[新規登録<br>singin.php] -- 登録できた --> H[ホーム<br>home.php]
    S -- メールが登録済み --> S
    L[ログイン<br>login.php] -- パスワードが一致 --> H
    L -- 一致しない --> L
    H -. 開いたときに<br>ログインを確認できない .-> L
```

ホームは、セッションか Cookie でログインを確認できればそのまま表示します（確認のしかたは次の章）。

---

## しくみの全体像

ページを開くたびに `check_login()` が 3 つの関門を順に確かめます。

```mermaid
flowchart TD
    A([home.php を開く]) --> B{セッションに auth_mail がある<br>かつ 端末（UA のハッシュ）が一致}
    B -- はい --> OK([そのまま表示])
    B -- いいえ --> C{Cookie に auth_mail がある}
    C -- いいえ --> L([login.php へ])
    C -- はい --> D[(DB から token と device を取得)]
    D --> E{DB の device = 今の UA のハッシュ<br>かつ DB の token = Cookie の auth_token}
    E -- はい --> R[トークンを作り直して<br>セッションと Cookie を更新]
    R --> OK
    E -- いいえ --> X[セッションを破棄] --> L
```

| 関門 | どこに保存 | 中身 | 有効期間 |
| --- | --- | --- | --- |
| 1. セッション | サーバー（`$_SESSION`） | `auth_name` `auth_mail` `auth_device` | ブラウザを閉じるまで |
| 2. Cookie | ブラウザ | `auth_name` `auth_mail` `auth_token` | 7 日間（使うたびに延長） |
| 3. DB | `users` テーブル | `token`（50 文字）`device`（UA の SHA-256） | 次にトークンを作り直すまで |

セッションが生きている間は DB に問い合わせず、セッションが切れたときだけ Cookie のトークンを DB と照らし合わせます。

## 3 つの流れ

### 新規登録

```mermaid
sequenceDiagram
    participant B as ブラウザ
    participant S as singin.php
    participant DB as users
    B->>S: 名前・メール・パスワードを POST
    S->>DB: 同じメールが何件あるか
    alt 0 件
        S->>S: password_hash() でハッシュ化
        S->>DB: INSERT
        S->>S: set_token()（下記）
        S-->>B: home.php へリダイレクト
    else すでにある
        S-->>B: 登録画面のまま
    end
```

### ログイン

```mermaid
sequenceDiagram
    participant B as ブラウザ
    participant L as login.php
    participant DB as users
    B->>L: メール・パスワードを POST
    L->>DB: そのメールのパスワードハッシュを取得
    L->>L: password_verify()
    alt 一致
        L->>L: set_token()
        L-->>B: home.php へリダイレクト
    else 不一致・存在しない
        L-->>B: ログイン画面のまま
    end
```

### `set_token()` がやること（ログイン・新規登録・自動ログインで共通）

1. `random_bytes(25)` で 50 文字のトークンを作る
2. 今のブラウザの User-Agent を SHA-256 にかけて「端末の指紋」にする
3. トークンと指紋を DB の `users` に書き込む（前のトークンは上書き）
4. セッションに名前・メール・指紋を入れる
5. Cookie に名前・メール・トークンを 7 日間で入れる（`HttpOnly`、`SameSite=Strict`）

自動ログインが成功するたびにこれが走るので、**トークンは毎回作り直されます**。

## 工夫したところ

- **SQL はすべてプリペアドステートメント**：入力をそのまま SQL に混ぜないので、SQL インジェクションを防げる
- **パスワードは `password_hash()` / `password_verify()`**：DB には元のパスワードを残さない
- **トークンは `random_bytes()`**：推測されにくい乱数から作る
- **Cookie に `HttpOnly` と `SameSite=Strict`**：JavaScript から読めず、よそのサイトからのリクエストには付かない
- **使うたびにトークンを作り直す**：古いトークンは一度使われた時点で無効になる。盗まれたトークンが使われると本人側のトークンが合わなくなり、次にセッションが切れたときにログインし直しを求められる（本人がログインし直せば、今度は盗んだ側のトークンが無効になる）
- **端末（User-Agent）との結び付け**：Cookie だけを別のブラウザに持ち出しても通らない
- **DB の接続情報は環境変数**：`.env` に置き、リポジトリには入れない

## 動かし方

Docker Desktop を起動してから：

```bash
cp .env.example .env
```

`.env` の 2 つのパスワードを好きな値に書き換えて：

```bash
docker compose up --build
```

ブラウザで新規登録ページを開きます。

- 新規登録：<http://localhost:8080/record/php/page/singin.php>
- ログイン：<http://localhost:8080/record/php/page/login.php>
- ホーム：<http://localhost:8080/record/php/page/home.php>

Cookie はドメイン `localhost` 向けに発行しているので、`127.0.0.1` ではなく `localhost` で開いてください。

## ファイル構成

```
php/
  auth/
    auth_login.php      login()（パスワード照合）と check_login()（自動ログインの入口）
    auth_sessiions.php  set_token() / check_token() / Cookie・セッションの作成と削除
    auth_singin.php     singin()（新規登録）
  page/
    singin.php          新規登録画面
    login.php           ログイン画面
    home.php            ログイン後のプロフィール画面
  config/
    connect_db.php      PDO 接続
    user_db.php         接続情報（環境変数から読む）
    utile.php           h()（エスケープ）と redirect()
sql/table.sql           users テーブル
docs/images/            この README の画面画像
debug/                  UA の確認、セッション・Cookie の手動リセット
```

## 振り返り：今ならこう直す

はじめて作ったものなので、あとから見返して気づいた点も残しておきます。

**安全性**

1. **トークンを DB に平文で保存している**　DB が漏れるとそのままログインに使える。DB にはトークンのハッシュを保存し、照合は `hash_equals()` で行う（`===` は比較にかかる時間から中身を推測される余地がある）
2. **ログイン直後に `session_regenerate_id(true)` を呼んでいない**　ログイン前のセッション ID を使い続けるため、セッション固定攻撃を受けうる
3. **Cookie にメールアドレスをそのまま入れている**　ID としてはランダムな値（selector）を使い、トークン（validator）と組にする方式のほうがよい。`auth_name` の Cookie は実はどこからも読んでいない
4. **User-Agent は誰でも偽装できる**　端末の結び付けは「おまけの壁」程度。逆に、ブラウザの更新で UA が変わると自動ログインが切れる
5. **ログインの試行回数に制限がない**
6. **`secure => false`**　ローカルの HTTP で動かすため。本番では `true` にする

**動き**

7. **1 アカウントにトークンが 1 つだけ**　スマホでログインすると、PC 側の自動ログインが切れる。トークンを別テーブルに分ければ複数端末に対応できる
8. **登録時に `h()` でエスケープしてから保存している**　`&` や `'` を含むメールで登録すると、ログイン時の照合が合わなくなる。エスケープは保存時ではなく表示時（`home.php` の `echo`）に行うべき
9. **ログアウト機能がない**　削除用の関数（`erase_session` など）はあるが、画面からは呼べず `debug/reset.php` で手動
10. **自動ログインに失敗しても Cookie を消していない**　また、DB にユーザーがいない・トークンの Cookie がないときに未定義の配列を参照して警告が出る
11. **エラーメッセージが画面に出ない**　`$massage` を作っているが、表示する部分がない

**コード**

12. `connect_db()` が `static` の変数を活かしておらず、呼ぶたびに新しく接続している
13. `fetchAll(PDO::ATTR_AUTOCOMMIT)` は取得方法の指定として誤り。値がたまたま 0（既定）なので動いている。`PDO::FETCH_ASSOC` が正しい
14. `login()` の中で名前を SELECT しているが結果を使っていない。`singin()` の `return` の後のコードには到達しない

## 開発の記録

| 日付 | できたこと |
| --- | --- |
| 2025-05-11 | 新規登録・ログイン・セッション・自動ログインを実装 |
| 2025-06-04 | MAMP 環境で動くように接続先を修正 |
| 2025-06-10 | ホーム画面のデザインを実装 |
| 2025-06-14 | プロフィール表示が完成 |
| 2026-05-30 | Docker 化（接続情報を環境変数へ） |

公開にあたり、過去のコミットに含まれていたローカル開発用 DB のパスワードは履歴から取り除いています。
