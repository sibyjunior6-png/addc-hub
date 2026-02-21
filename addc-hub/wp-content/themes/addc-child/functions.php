<?php
/**
 * ADDC Child theme functions and definitions
 *
 * @package ADDC_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Enqueue parent and child theme styles.
 */
function addc_child_enqueue_styles() {
    $parent_handle = 'astra-theme'; // assuming Astra parent theme
    $parent_style = 'astra-style';

    wp_enqueue_style( $parent_handle, get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( $parent_style, get_stylesheet_directory_uri() . '/style.css', array( $parent_handle ), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'addc_child_enqueue_styles' );

/**
 * Theme supports and setup
 */
function addc_child_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    register_nav_menu( 'primary', __( 'Primary Menu', 'addc-child' ) );
}
add_action( 'after_setup_theme', 'addc_child_setup' );
