<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Rot_Seo_Settings {
    const OPTION = 'rot_seo_post_type_noindex';
    const META_PREFIX = '_rot_seo_';

    public static function supported_post_types() {
        // Meta fields for content that has a public URL and an editing UI.
        return get_post_types( [ 'public' => true, 'show_ui' => true ], 'objects' );
    }

    public static function setting_post_types() {
        // Display every registered type with an admin UI, including non-public ones.
        return get_post_types( [ 'show_ui' => true ], 'objects' );
    }

    public static function default_noindex( $post_type ) {
        $settings = get_option( self::OPTION, [] );
        return is_array( $settings ) && ! empty( $settings[ $post_type ] );
    }

    public static function robots_choice( $post_id ) {
        $value = get_post_meta( $post_id, self::META_PREFIX . 'robots', true );
        return in_array( $value, [ 'index', 'noindex' ], true ) ? $value : 'inherit';
    }

    public static function should_noindex( $post_id ) {
        $choice = self::robots_choice( $post_id );
        if ( 'noindex' === $choice ) {
            return true;
        }
        if ( 'index' === $choice ) {
            return false;
        }
        return self::default_noindex( get_post_type( $post_id ) );
    }

    public static function meta( $post_id, $name ) {
        return (string) get_post_meta( $post_id, self::META_PREFIX . $name, true );
    }
}
