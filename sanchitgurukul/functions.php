<?php
// Minimal safe functions.php — fallback for Sanchit Gurukul theme
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup
 */
function sanchit_setup_minimal() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'sanchit' ),
        'footer'  => __( 'Footer Menu',  'sanchit' ),
    ) );
}
add_action( 'after_setup_theme', 'sanchit_setup_minimal' );

/**
 * Enqueue styles
 */
function sanchit_enqueue_assets_minimal() {
    wp_enqueue_style( 'sanchit-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'sanchit_enqueue_assets_minimal' );

/**
 * Track and display post views
 */
function sanchit_set_post_views( $postID ) {
    $count_key = 'post_views_count';
    $count = get_post_meta( $postID, $count_key, true );
    if ( $count === '' ) {
        // initialize as 0
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
    } else {
        $count = (int) $count;
        $count++;
        update_post_meta( $postID, $count_key, $count );
    }
}

function sanchit_get_post_views( $postID ) {
    $count_key = 'post_views_count';
    $count = get_post_meta( $postID, $count_key, true );
    if ( $count === '' ) {
        return '0';
    }
    return (string) $count;
}

/**
 * Increment count whenever a post is viewed
 */
add_action( 'wp_head', function() {
    if ( is_singular() ) {
        global $post;
        if ( isset( $post->ID ) && $post->ID ) {
            sanchit_set_post_views( $post->ID );
        }
    }
});

/**
 * Return views for the latest post (or 0)
 */
function sanchit_get_latest_post_views() {
    $recent = get_posts( array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'fields'         => 'ids',
    ) );
    if ( empty( $recent ) ) {
        return 0;
    }
    $id = (int) $recent[0];
    if ( function_exists( 'sanchit_get_post_views' ) ) {
        return (int) sanchit_get_post_views( $id );
    }
    // fallback: try meta key
    $count = get_post_meta( $id, 'post_views_count', true );
    return $count ? (int) $count : 0;
}

/**
 * Example: remove 'customize' link from sharing links if present
 * (Keep this function harmless — change or remove as desired.)
 */
function sg_remove_customize_link( $sharing_links ) {
    if ( isset( $sharing_links['customize'] ) ) {
        unset( $sharing_links['customize'] );
    }
    return $sharing_links;
}
function sanchit_simple_enqueue(){
    wp_enqueue_style('sanchit-simple-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts','sanchit_simple_enqueue');

add_theme_support('post-thumbnails');
add_theme_support('title-tag');
// Enqueue the theme stylesheet
function sg_simple_enqueue(){
    wp_enqueue_style('sanchit-simple-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts','sg_simple_enqueue');

// Theme supports
add_theme_support('post-thumbnails');
add_theme_support('title-tag');

// Register left and right sidebars
function sg_register_sidebars(){
    register_sidebar(array(
        'name'          => 'Left Sidebar',
        'id'            => 'left-sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => 'Right Sidebar',
        'id'            => 'right-sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init','sg_register_sidebars');

// Simple excerpt helper
function sg_excerpt($post_id, $len=18){
    $excerpt = get_the_excerpt($post_id);
    if(!$excerpt) $excerpt = wp_trim_words(get_post_field('post_content', $post_id), $len);
    return $excerpt;
}