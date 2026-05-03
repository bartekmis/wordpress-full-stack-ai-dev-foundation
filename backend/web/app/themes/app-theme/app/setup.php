<?php

namespace App;

add_action('after_setup_theme', function () {
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'app-theme'),
        'footer_navigation'  => __('Footer Navigation', 'app-theme'),
    ]);

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    remove_theme_support('block-templates');
    remove_theme_support('core-block-patterns');
}, 20);

/*
|--------------------------------------------------------------------------
| Disable Gutenberg
|--------------------------------------------------------------------------
| The content builder lives in Carbon Fields, not in blocks. Disable the
| block editor across post types and the widgets screen so the admin shows
| the classic editor (which still renders Carbon Fields metaboxes).
*/
add_filter('use_block_editor_for_post_type', '__return_false', 100);
add_filter('use_widgets_block_editor', '__return_false');

// Hide the WYSIWYG content editor on pages - all content lives in Carbon Fields.
add_action('init', function () {
    remove_post_type_support('page', 'editor');
}, 100);

// Drop Gutenberg's frontend stylesheets (block library + global styles).
// Save weight on every page since no blocks are ever rendered.
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}, 100);
