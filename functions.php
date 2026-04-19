<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function lf_featured_cases_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'law-firm-featured-cases'),
    ));
}
add_action('after_setup_theme', 'lf_featured_cases_theme_setup');

/**
 * Enqueue styles
 */
function lf_featured_cases_enqueue_assets() {
    wp_enqueue_style(
        'lf-featured-cases-style',
        get_stylesheet_uri(),
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'lf_featured_cases_enqueue_assets');

/**
 * Register Custom Post Type: Featured Case
 */
function lf_register_featured_case_cpt() {
    $labels = array(
        'name'                  => __('Featured Cases', 'law-firm-featured-cases'),
        'singular_name'         => __('Featured Case', 'law-firm-featured-cases'),
        'menu_name'             => __('Featured Cases', 'law-firm-featured-cases'),
        'name_admin_bar'        => __('Featured Case', 'law-firm-featured-cases'),
        'add_new'               => __('Add New', 'law-firm-featured-cases'),
        'add_new_item'          => __('Add New Featured Case', 'law-firm-featured-cases'),
        'new_item'              => __('New Featured Case', 'law-firm-featured-cases'),
        'edit_item'             => __('Edit Featured Case', 'law-firm-featured-cases'),
        'view_item'             => __('View Featured Case', 'law-firm-featured-cases'),
        'all_items'             => __('All Featured Cases', 'law-firm-featured-cases'),
        'search_items'          => __('Search Featured Cases', 'law-firm-featured-cases'),
        'not_found'             => __('No featured cases found.', 'law-firm-featured-cases'),
        'not_found_in_trash'    => __('No featured cases found in Trash.', 'law-firm-featured-cases'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-portfolio',
        'has_archive'        => false,
        'show_in_rest'       => true,
        'supports'           => array('title'),
        'rewrite'            => array('slug' => 'featured-cases'),
    );

    register_post_type('featured_case', $args);
}
add_action('init', 'lf_register_featured_case_cpt');

/**
 * Register ACF field group in code
 */
function lf_register_featured_case_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_featured_case_details',
        'title' => 'Featured Case Details',
        'fields' => array(
            array(
                'key' => 'field_case_type',
                'label' => 'Case Type',
                'name' => 'case_type',
                'type' => 'text',
                'instructions' => 'Enter the case type (e.g. Car Accident, Work Injury).',
                'required' => 1,
                'wrapper' => array(
                    'width' => '50',
                ),
            ),
            array(
                'key' => 'field_settlement_amount',
                'label' => 'Settlement Amount',
                'name' => 'settlement_amount',
                'type' => 'text',
                'instructions' => 'Enter the settlement amount (e.g. $25,000).',
                'required' => 1,
                'wrapper' => array(
                    'width' => '50',
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'featured_case',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
    ));
}
add_action('acf/init', 'lf_register_featured_case_acf_fields');