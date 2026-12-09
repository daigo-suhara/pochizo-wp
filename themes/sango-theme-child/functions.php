<?php
/**
 * SANGO Child Theme (pochizo) functions and definitions.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue child theme stylesheet and highlight.js for syntax highlighting.
 */
add_action('wp_enqueue_scripts', function () {
    $style_path = get_stylesheet_directory() . '/style.css';
    $version    = file_exists($style_path) ? (string) filemtime($style_path) : '1.0.0';

    if (is_singular()) {
        wp_enqueue_style(
            'pochizo-hljs-style',
            'https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/styles/github-dark.min.css',
            [],
            '11.11.1'
        );
        wp_enqueue_script(
            'pochizo-hljs',
            'https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.11.1/highlight.min.js',
            [],
            '11.11.1',
            true
        );
        wp_add_inline_script('pochizo-hljs', <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
  if (typeof hljs !== 'undefined') {
    document.querySelectorAll('.entry-content pre code').forEach(function (block) {
      hljs.highlightElement(block);
    });
  }
  document.querySelectorAll('.entry-content pre').forEach(function (pre) {
    var code = pre.querySelector('code');
    if (!code || pre.querySelector('.pz-copy-btn')) return;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'pz-copy-btn';
    btn.textContent = 'Copy';
    btn.setAttribute('aria-label', 'コードをコピー');
    btn.addEventListener('click', function () {
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(code.textContent).then(function () {
        btn.textContent = 'Copied!';
        btn.classList.add('is-copied');
        setTimeout(function () {
          btn.textContent = 'Copy';
          btn.classList.remove('is-copied');
        }, 1800);
      });
    });
    pre.appendChild(btn);
  });
});
JS
        );
    }

    wp_enqueue_style(
        'pochizo-child-style',
        get_stylesheet_uri(),
        ['sng-stylesheet', 'sng-option'],
        $version
    );
}, 100);

/**
 * Register "Work" custom post type to separate portfolio/works from blog posts.
 */
add_action('init', function () {
    register_post_type('work', [
        'labels' => [
            'name'               => 'Work',
            'singular_name'      => 'Work',
            'add_new'            => '新規追加',
            'add_new_item'       => 'Workを追加',
            'edit_item'          => 'Workを編集',
            'new_item'           => '新しいWork',
            'view_item'          => 'Workを表示',
            'search_items'       => 'Workを検索',
            'not_found'          => 'Workが見つかりません',
            'not_found_in_trash' => 'ゴミ箱にWorkはありません',
            'all_items'          => 'Work一覧',
        ],
        'public'        => true,
        'has_archive'   => true,
        'show_in_rest'  => true,
        'menu_position' => 5,
        'menu_icon'     => 'dashicons-portfolio',
        'rewrite'       => ['slug' => 'work', 'with_front' => false],
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields'],
        'taxonomies'    => ['post_tag'],
    ]);
});
