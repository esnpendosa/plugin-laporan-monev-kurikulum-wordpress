<?php
/**
 * Plugin Name: Monev Kurikulum
 * Description: Plugin WordPress khusus untuk memposting Laporan Monev Kurikulum dalam desain kartu artikel premium yang dominan biru, interaktif, dan responsif.
 * Version: 1.0.0
 * Author: muhammad as'ad muhibbin akbar
 * Text Domain: monev-kurikulum
 * Domain Path: /languages
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define Constants
define( 'MONEV_KURIKULUM_VERSION', '1.0.0' );
define( 'MONEV_KURIKULUM_PATH', plugin_dir_path( __FILE__ ) );
define( 'MONEV_KURIKULUM_URL', plugin_dir_url( __FILE__ ) );

/**
 * Seed default categories on plugin activation
 */
function monev_kurikulum_activate() {
    // Register CPT & Taxonomy temporarily to seed terms
    require_once MONEV_KURIKULUM_PATH . 'includes/class-monev-cpt.php';
    $cpt = new Monev_Kurikulum_CPT();
    $cpt->register_post_type();
    $cpt->register_taxonomy();

    $default_terms = [
        'Fakultas Pertanian',
        'Fakultas Ekonomi dan Bisnis',
        'Fakultas Keguruan dan Ilmu Pendidikan',
        'Fakultas Agama Islam',
        'Fakultas Teknik',
        'Fakultas Psikologi',
        'Fakultas Hukum',
        'Pascasarjana',
        'Fakultas Kesehatan'
    ];

    foreach ( $default_terms as $term ) {
        if ( ! term_exists( $term, 'fakultas_kurikulum' ) ) {
            wp_insert_term( $term, 'fakultas_kurikulum' );
        }
    }

    // Seed an elegant example post if none exists to instantly showcase the layout
    $existing_posts = get_posts([
        'post_type'   => 'monev_kurikulum',
        'post_status' => 'any',
        'numberposts' => 1
    ]);

    if ( empty( $existing_posts ) ) {
        $post_id = wp_insert_post([
            'post_title'   => 'Laporan Monev Kurikulum - Fakultas Teknik',
            'post_content' => 'Laporan hasil Monitoring dan Evaluasi Kurikulum tingkat program studi di lingkungan Fakultas Teknik. Laporan ini mencakup evaluasi relevansi kurikulum, pencapaian pembelajaran lulusan (CPL), serta efektivitas proses pembelajaran teoritis dan praktis selama semester berjalan.',
            'post_status'  => 'publish',
            'post_type'    => 'monev_kurikulum'
        ]);

        if ( ! is_wp_error( $post_id ) ) {
            // Assign custom taxonomy term (Fakultas Teknik)
            $term = get_term_by( 'name', 'Fakultas Teknik', 'fakultas_kurikulum' );
            if ( $term ) {
                wp_set_post_terms( $post_id, [ $term->term_id ], 'fakultas_kurikulum' );
            }

            // Set metadata using isolated keys
            update_post_meta( $post_id, '_monev_kurikulum_tahun_akademik', '2024/2025' );
            update_post_meta( $post_id, '_monev_kurikulum_semester', 'Ganjil' );
            update_post_meta( $post_id, '_monev_kurikulum_custom_link', 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf' );
            update_post_meta( $post_id, '_monev_kurikulum_pdf_name', 'contoh_laporan_monev_kurikulum.pdf' );
        }
    }
}
register_activation_hook( __FILE__, 'monev_kurikulum_activate' );

// Include necessary files
require_once MONEV_KURIKULUM_PATH . 'includes/class-monev-cpt.php';
require_once MONEV_KURIKULUM_PATH . 'includes/class-monev-shortcode.php';

// Instantiate classes
function monev_kurikulum_init() {
    new Monev_Kurikulum_CPT();
    new Monev_Kurikulum_Shortcode();
}
add_action( 'plugins_loaded', 'monev_kurikulum_init' );
