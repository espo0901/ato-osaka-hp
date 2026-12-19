<?php

/**
 * Title: お問い合わせページ
 * Slug: ato-osaka/contact
 * Categories: ato-osaka
 * Description: contactページの再現パターン。フォームはContact Form 7のショートコードに差し替える。
 */
?>
<!-- wp:group {"className":"ato-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group ato-section">
    <div class="ato-section__inner">
        <!-- wp:heading -->
        <h2 class="wp-block-heading">お問い合わせフォーム</h2>
        <!-- /wp:heading -->
        <!-- wp:paragraph {"align":"center"} -->
        <p class="has-text-align-center">見学のご相談など、お気軽にお問い合わせください。</p>
        <!-- /wp:paragraph -->
        <!-- wp:shortcode -->
        [contact-form-7 id="※ここにCF7のフォームID" title="お問合せ"]
        <!-- /wp:shortcode -->
        <!-- wp:paragraph {"align":"center"} -->
        <p class="has-text-align-center">※ 上のショートコードは、Contact Form 7で作成したフォーム（名前／メール／お問い合わせ内容）の実IDに差し替えてください。スパム対策はCF7のTurnstile連携を推奨。</p>
        <!-- /wp:paragraph -->
    </div>
</div>
<!-- /wp:group -->