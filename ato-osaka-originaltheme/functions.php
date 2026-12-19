<?php

/**
 * ATO Osaka Original theme functions.
 * PHP 7.4 でも動く書き方に限定する（移行時のPHP最新化前でも有効化できるため）。
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * テーマ基本設定。
 */
function ato_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 320,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');

    register_nav_menus(array(
        'primary' => 'メインメニュー',
        'footer'  => 'フッターメニュー',
    ));
}
add_action('after_setup_theme', 'ato_setup');

/**
 * CSS読み込み。jQuery等のJS依存は持たない（メニューはCSS＋最小JS）。
 */
function ato_enqueue_assets()
{
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style(
        'ato-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        $version
    );
    wp_enqueue_script(
        'ato-nav',
        get_template_directory_uri() . '/assets/js/nav.js',
        array(),
        $version,
        true
    );
}
add_action('wp_enqueue_scripts', 'ato_enqueue_assets');

/**
 * ブロックパターンカテゴリ登録。
 * パターン本体は patterns/ 配下のPHPファイル（WordPress標準の自動登録）。
 */
function ato_register_pattern_category()
{
    register_block_pattern_category('ato-osaka', array(
        'label' => 'エイティオー',
    ));
}
add_action('init', 'ato_register_pattern_category');

/**
 * コメント全面無効化。
 * 理由: 公開3ページにコメント欄はなく、承認待ち233件が溜まっていたため。
 * プラグイン（Akismet等）を残さずにスパム面を閉じる。
 */
function ato_disable_comments_post_types()
{
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
}
add_action('admin_init', 'ato_disable_comments_post_types');

function ato_comments_closed($open)
{
    return false;
}
add_filter('comments_open', 'ato_comments_closed', 20);
add_filter('pings_open', 'ato_comments_closed', 20);

function ato_hide_existing_comments($comments)
{
    return array();
}
add_filter('comments_array', 'ato_hide_existing_comments', 10);

function ato_remove_comments_menu()
{
    remove_menu_page('edit-comments.php');
}
add_action('admin_menu', 'ato_remove_comments_menu');

function ato_remove_comments_admin_bar($wp_admin_bar)
{
    $wp_admin_bar->remove_node('comments');
}
add_action('admin_bar_menu', 'ato_remove_comments_admin_bar', 999);

/**
 * 不要なhead出力を削る（絵文字スクリプト、WLW、generator等）。
 */
function ato_cleanup_head()
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_generator');
}
add_action('init', 'ato_cleanup_head');

/**
 * Contact Form 7 前提の調整。
 * CF7のCSSはテーマ側で上書きする（assets/css/main.css の .wpcf7 節）。
 * 自動整形（wpautop）によるレイアウト崩れを防ぐ。
 */
add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * メニュー未設定時のフォールバック（TOP / works / contact）。
 */
function ato_fallback_menu()
{
    echo '<ul id="primary-menu" class="primary-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">TOP</a></li>';
    echo '<li><a href="' . esc_url(home_url('/works/')) . '">お仕事内容</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact/')) . '">お問い合わせ</a></li>';
    echo '</ul>';
}
