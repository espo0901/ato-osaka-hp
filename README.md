# ato-osaka-hp

ato-osaka.com（エイティオー、espo WP-01）のオリジナルWordPressテーマ。
Elementor / Elementor Pro からの脱却用。見た目（UI）は現行サイトを再現し、本文はブロックエディタで編集できる形にする。

## 構成（jobplus-shibuya-hp と同型）

```
ato-osaka-hp/
├── ato-osaka-originaltheme/   # テーマ実体（wp-content/themes/ へ配置）
│   ├── style.css / functions.php / header.php / footer.php
│   ├── index.php / page.php / 404.php
│   ├── theme.json             # カラーパレット・フォントサイズ
│   ├── assets/css/ assets/js/
│   └── patterns/              # ブロックパターン TOP / works / contact
├── docs/                      # ミッション・完了条件
├── AGENTS.md                  # AI実装者向け共通ルール
└── PROJECT_CONTEXT.md         # 案件の事実
```

## 方針

- プラグイン最終形は **Contact Form 7 のみ**（自動更新ON）。スパム対策はCF7のTurnstile連携。
- コメントはテーマ側で全面無効化（Akismet不要）。
- 画像はテーマに同梱しない。既存メディアライブラリ（59件）をそのまま使い、パターン内の画像URL（`/wp-content/uploads/...` 相対参照）を画像ブロックから差し替える。
- PHP 7.4 でも動く書き方（移行時のPHP最新化前に有効化できる）。ただし本番移行時はWP・PHPの最新化とセットで行う。
- CSSはブラウザ自動計算（clamp / word-break: auto-phrase / text-wrap）を優先し、画面幅ごとの手調整を増やさない。

## 移行手順

1. **バックアップ**: ファイル＋DB。復元手段を確認してから進める（AI1WMのローカル保存だけに頼らない）。
2. **隔離環境で検証**: テーマを配置・有効化し、3ページにパターンを貼って表示比較。
3. **パターン貼り付け**: 各固定ページでブロックパターン「エイティオー」から TOP / お仕事内容 / お問い合わせ を挿入。画像・リンク・STEP本文・地図埋め込みを現行ページに合わせて差し替え。
4. **CF7設置**: フォーム（名前／メール／お問い合わせ内容）を作成し、contactパターンのショートコードIDを実IDに差し替え。Turnstile連携を設定し、実送信テストで受信確認。
5. **メニュー設定**: 外観＞メニューで primary（TOP／お仕事内容／お問い合わせ）と footer を割り当て。ロゴはカスタマイザーで設定。
6. **Elementor無効化**: 表示が揃ったら Elementor / Elementor Pro / Astra / 更新停止系プラグインを無効化→削除。プラグインはCF7のみ残す。
7. **最新化**: WP本体・PHPをサポート中の版へ。自動更新を有効化し、WAF有効化も検討。
8. **表示比較**: PC／スマホ実機で現行サイトと見比べ、フォーム送信・リンク・PDF（スコア表）を確認。

## 未確認事項

- Code Snippets 有効1件「無題 #5」の用途（移行前に中身確認。必要ならテーマへ移管）
- contactフォームの現行送信先メールアドレス
- スマホ実機での表示・ハンバーガーメニュー展開
- Elementor Pro 契約アカウント・課金（台帳ISS-001参照。脱却後は解約判断が必要）
- worksページのSTEP本文の正確な移し替え（パターン内はプレースホルダー）

## 検証状態

- PHP構文・CSS・ブロックマークアップ整合はスクリプト確認済み（docs/DONE.md）。
- WordPress実機での表示確認は未実施。
