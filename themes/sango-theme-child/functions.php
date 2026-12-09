<?php
/**
 * SANGO Child Theme (pochizo) functions and definitions.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue child theme stylesheet after SANGO parent styles.
 */
add_action('wp_enqueue_scripts', function () {
    $style_path = get_stylesheet_directory() . '/style.css';
    $version    = file_exists($style_path) ? (string) filemtime($style_path) : '1.0.0';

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

/**
 * Wire #sng_drawer and #sng_search links in mobile fixed footer menu to SANGO native drawer and search modal.
 */
add_action('wp_footer', function () {
    if (!wp_is_mobile()) {
        return;
    }
    ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('a[href="#sng_drawer"]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var input = document.getElementById('drawer__input');
      if (input) input.checked = !input.checked;
    });
  });
  document.querySelectorAll('a[href="#sng_search"]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var input = document.getElementById('header-search-input');
      if (input) {
        input.checked = !input.checked;
        if (input.checked) {
          var field = document.querySelector('.header-search__modal .searchform__input');
          if (field) setTimeout(function () { field.focus(); }, 50);
        }
      }
    });
  });
});
</script>
    <?php
}, 99);
