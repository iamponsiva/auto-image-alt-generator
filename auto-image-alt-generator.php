<?php
/**
 * Plugin Name: Auto Image Alt Generator
 * Plugin URI:  https://wordpress.org/plugins/auto-image-alt-generator
 * Description: Automatically adds an alt text to images based on their filename if no alt text is provided.
 * Version:     1.0
 * Author:      Ponsiva Pandian
 * Author URI:  http://iamponsiva.rf.gd
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: auto-image-alt-generator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Automatically add alt text based on filename when image is uploaded.
 */
function aag_add_image_alt_text( $post_ID ) {
    // Get the attachment post
    $attachment = get_post( $post_ID );

    // Proceed only if it's an image
    if ( $attachment && strpos( $attachment->post_mime_type, 'image/' ) !== false ) {

        // Get current alt text
        $alt = get_post_meta( $post_ID, '_wp_attachment_image_alt', true );

        if ( empty( $alt ) ) {
            // Get file name without extension
            $filename = pathinfo( $attachment->post_title, PATHINFO_FILENAME );

            // Convert filename to readable text
            $alt_text = ucwords( str_replace( array('-', '_'), ' ', $filename ) );

            // Update alt text
            update_post_meta( $post_ID, '_wp_attachment_image_alt', sanitize_text_field( $alt_text ) );
        }
    }
}
add_action( 'add_attachment', 'aag_add_image_alt_text' );
