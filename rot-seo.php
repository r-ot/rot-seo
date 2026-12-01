<?php
/**
 * Plugin Name: ROT SEO
 * Description: Schlanke SEO- und Social-Metadaten pro Inhalt sowie Noindex-Regeln pro Post Type.
 * Version: 0.1.2
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: ROT
 * Text Domain: rot-seo
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ROT_SEO_VERSION', '0.1.2' );
define( 'ROT_SEO_PATH', plugin_dir_path( __FILE__ ) );
define( 'ROT_SEO_URL', plugin_dir_url( __FILE__ ) );

require_once ROT_SEO_PATH . 'includes/class-rot-seo-settings.php';
require_once ROT_SEO_PATH . 'includes/class-rot-seo-admin.php';
require_once ROT_SEO_PATH . 'includes/class-rot-seo-output.php';

add_action( 'plugins_loaded', static function () {
    if ( is_admin() ) {
        new Rot_Seo_Admin();
    }
    new Rot_Seo_Output();
} );
