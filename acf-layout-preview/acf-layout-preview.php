<?php
/**
 * Plugin Name: ACF Layout Preview
 * Description: Adds visual previews for ACF Flexible Content layouts (inline thumbnails and hover popups).
 * Version: 1.0.0
 * Author: Antigravity
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// 1. Register Options Page
add_action( 'acf/init', function () {
    if ( function_exists( 'acf_add_options_page' ) ) {
        acf_add_options_page( array(
            'page_title' => 'Component Preview',
            'menu_title' => 'Component Preview',
            'menu_slug'  => 'component-preview',
            'capability' => 'manage_options',
            'redirect'   => false,
        ) );
    }
}, 10 );

// 2. Dynamically Register Custom Fields based on page_sections layouts
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) || ! function_exists( 'acf_get_field' ) ) {
        return;
    }

    // Try to find layouts from the page_sections flexible content field
    $page_sections = acf_get_field( 'page_sections' );
    if ( ! $page_sections ) {
        // Fallback search by field key from theme local JSON
        $page_sections = acf_get_field( 'field_6a02fafaf4280' );
    }

    $fields = array();

    if ( $page_sections && isset( $page_sections['layouts'] ) && is_array( $page_sections['layouts'] ) ) {
        foreach ( $page_sections['layouts'] as $layout ) {
            $layout_name = $layout['name'];
            $layout_label = $layout['label'];

            $fields[] = array(
                'key'           => 'field_preview_' . $layout_name,
                'label'         => $layout_label,
                'name'          => $layout_name, // Exact layout ID/name as field name
                'type'          => 'image',
                'instructions'  => sprintf( 'Upload a hover preview image for the %s layout.', $layout_label ),
                'required'      => 0,
                'conditional_logic' => 0,
                'wrapper'       => array(
                    'width' => '33.33%', // 3-column dashboard grid
                    'class' => '',
                    'id'    => '',
                ),
                'return_format' => 'url',
                'preview_size'  => 'medium',
                'library'       => 'all',
            );
        }
    } else {
        // Fallback message field if page_sections or layouts not found
        $fields[] = array(
            'key'     => 'field_preview_no_layouts',
            'label'   => 'Notice',
            'name'    => 'no_layouts_found',
            'type'    => 'message',
            'message' => 'No active layouts were found in the "page_sections" flexible content field. Please ensure they are loaded and active.',
        );
    }

    acf_add_local_field_group( array(
        'key'      => 'group_component_previews',
        'title'    => 'Component Previews',
        'fields'   => $fields,
        'location' => array(
            array(
                array(
                    'param'    => 'options_page',
                    'operator' => '==',
                    'value'    => 'component-preview',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen'        => '',
        'active'                => true,
        'description'           => '',
    ) );
}, 20 ); // Priority 20 ensures page_sections has been registered by other plugins/theme

// 3. Localize image mappings for the hover script
add_action( 'acf/input/admin_enqueue_scripts', function () {
    $plugin_url = plugin_dir_url( __FILE__ );
    
    // Scan uploads directory for static file fallbacks
    $upload_dir = wp_upload_dir();
    $preview_dir_path = wp_normalize_path( $upload_dir['basedir'] . '/acf-layout-previews/' );
    $preview_dir_url = $upload_dir['baseurl'] . '/acf-layout-previews/';
    
    $images_mapping = array();
    
    // First, scan local folder as fallback
    if ( file_exists( $preview_dir_path ) && is_dir( $preview_dir_path ) ) {
        $files = glob( $preview_dir_path . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE );
        if ( $files ) {
            foreach ( $files as $file ) {
                $filename = basename( $file );
                $layout_name = pathinfo( $filename, PATHINFO_FILENAME );
                $images_mapping[ $layout_name ] = $preview_dir_url . $filename;
            }
        }
    }

    // Second, overwrite/extend with options page uploaded images
    if ( function_exists( 'acf_get_field' ) && function_exists( 'get_field' ) ) {
        $page_sections = acf_get_field( 'page_sections' );
        if ( ! $page_sections ) {
            $page_sections = acf_get_field( 'field_6a02fafaf4280' );
        }

        if ( $page_sections && isset( $page_sections['layouts'] ) && is_array( $page_sections['layouts'] ) ) {
            foreach ( $page_sections['layouts'] as $layout ) {
                $layout_name = $layout['name'];
                $layout_image = get_field( $layout_name, 'option' ); // Exact layout ID/name as key

                if ( $layout_image ) {
                    // Extract image URL from the return value (handles URL, Array, or ID safely)
                    if ( is_array( $layout_image ) && isset( $layout_image['url'] ) ) {
                        $images_mapping[ $layout_name ] = $layout_image['url'];
                    } elseif ( is_numeric( $layout_image ) ) {
                        $images_mapping[ $layout_name ] = wp_get_attachment_url( $layout_image );
                    } elseif ( is_string( $layout_image ) ) {
                        $images_mapping[ $layout_name ] = $layout_image;
                    }
                }
            }
        }
    }

    // Enqueue JS
    wp_enqueue_script(
        'acf-layout-preview',
        $plugin_url . 'assets/js/admin.js',
        array( 'jquery', 'acf-input' ),
        '1.0.0',
        true
    );

    // Enqueue CSS
    wp_enqueue_style(
        'acf-layout-preview',
        $plugin_url . 'assets/css/admin.css',
        array(),
        '1.0.0'
    );

    // Pass the mapping to JS
    wp_localize_script( 'acf-layout-preview', 'acfLayoutPreview', array(
        'images' => $images_mapping
    ) );
} );
