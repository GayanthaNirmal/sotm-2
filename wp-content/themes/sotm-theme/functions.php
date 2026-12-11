<?php
/**
 * SOTM Custom Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function sotm_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
}
add_action( 'after_setup_theme', 'sotm_theme_setup' );

function sotm_page_slug() {
    if ( is_front_page() || is_home() ) {
        return 'home';
    }

    global $post;
    if ( $post && ! empty( $post->post_name ) ) {
        $allowed = array( 'work', 'about', 'contact', 'my-project-x' );
        if ( in_array( $post->post_name, $allowed, true ) ) {
            return $post->post_name;
        }
    }

    $template = basename( get_page_template_slug() );
    $map = array(
        'page-work.php'         => 'work',
        'page-about.php'        => 'about',
        'page-contact.php'      => 'contact',
        'page-my-project-x.php' => 'my-project-x',
    );

    return isset( $map[ $template ] ) ? $map[ $template ] : 'home';
}

function sotm_enqueue_assets() {
    $theme_uri = get_template_directory_uri();
    $page      = sotm_page_slug();

    wp_enqueue_style( 'sotm-webflow', 'https://cdn.prod.website-files.com/6728a72e769070a603d43c13/css/siena-work-space.webflow.5a4c7c0c2.min.css', array(), null );
    wp_enqueue_style( 'sotm-out', 'https://siena-film-foundation.vercel.app/styles/out.css', array( 'sotm-webflow' ), null );
    wp_enqueue_style( 'sotm-main-cloud', 'https://siena-film-foundation.vercel.app/styles/main.css', array( 'sotm-out' ), null );
    wp_enqueue_style( 'sotm-common', $theme_uri . '/assets/css/common.css', array( 'sotm-main-cloud' ), '1.0.0' );
    wp_enqueue_style( 'sotm-page-' . $page, $theme_uri . '/assets/css/' . $page . '.css', array( 'sotm-common' ), '1.0.0' );

    wp_enqueue_script( 'sotm-touch-detect', $theme_uri . '/assets/js/common.js', array(), '1.0.0', false );
    wp_enqueue_script( 'sotm-app', 'https://siena-film-foundation.vercel.app/app.js', array(), null, true );
    wp_enqueue_script( 'sotm-jquery-cdn', 'https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=6728a72e769070a603d43c13', array(), null, true );
    wp_enqueue_script( 'sotm-webflow-schunk', 'https://cdn.prod.website-files.com/6728a72e769070a603d43c13/js/webflow.schunk.7bfea9800fb08bae.js', array( 'sotm-jquery-cdn' ), null, true );

    $webflow_main = ( 'work' === $page )
        ? 'https://cdn.prod.website-files.com/6728a72e769070a603d43c13/js/webflow.0a91112a.bed7af5b8ef7aa34.js'
        : 'https://cdn.prod.website-files.com/6728a72e769070a603d43c13/js/webflow.a0aa6ca1.a7ed9526f3bd2ad7.js';

    wp_enqueue_script( 'sotm-webflow-main', $webflow_main, array( 'sotm-webflow-schunk' ), null, true );
    wp_enqueue_script( 'sotm-page-' . $page, $theme_uri . '/assets/js/' . $page . '.js', array( 'sotm-webflow-main' ), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'sotm_enqueue_assets' );

function sotm_add_defer_attribute( $tag, $handle ) {
    $defer_handles = array( 'sotm-app' );
    if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, ' defer' ) ) {
        return str_replace( ' src=', ' defer src=', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'sotm_add_defer_attribute', 10, 2 );

/**
 * Redirect old static .html URLs to WordPress page URLs.
 * This prevents paths like /contact/about.html from loading the fallback index template.
 */
function sotm_redirect_static_html_urls() {
    if ( is_admin() ) {
        return;
    }

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
    $path        = trim( parse_url( $request_uri, PHP_URL_PATH ), '/' );

    $redirect_map = array(
        'index.html'        => '/',
        'work.html'         => '/work/',
        'about.html'        => '/about/',
        'contact.html'      => '/contact/',
        'my-project-x.html' => '/my-project-x/',
    );

    $last_segment = basename( $path );
    if ( isset( $redirect_map[ $last_segment ] ) ) {
        wp_safe_redirect( home_url( $redirect_map[ $last_segment ] ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'sotm_redirect_static_html_urls', 1 );
