<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Rot_Seo_Output {
    public function __construct() {
        add_filter( 'pre_get_document_title', [ $this, 'title' ], 20 );
        add_filter( 'wp_robots', [ $this, 'robots' ], 20 );
        add_action( 'wp_head', [ $this, 'head' ], 5 );
    }

    private function current_post_id() {
        if ( is_admin() || ! is_singular() ) {
            return 0;
        }
        $id = get_queried_object_id();
        return $id && isset( Rot_Seo_Settings::supported_post_types()[ get_post_type( $id ) ] ) ? $id : 0;
    }

    public function title( $title ) {
        $id = $this->current_post_id();
        if ( ! $id ) {
            return $title;
        }
        $custom = Rot_Seo_Settings::meta( $id, 'title' );
        return '' !== $custom ? $custom : $title;
    }

    public function robots( $robots ) {
        $id = $this->current_post_id();
        $noindex = $id && Rot_Seo_Settings::should_noindex( $id );
        if ( ! $id && is_post_type_archive() ) {
            $noindex = Rot_Seo_Settings::default_noindex( get_query_var( 'post_type' ) );
        }
        if ( $noindex ) {
            // Remove contradictory WordPress/default/plugin directives.
            unset( $robots['index'], $robots['follow'] );
            $robots['noindex'] = true;
            $robots['follow'] = true;
        }
        return $robots;
    }

    private function description( $id ) {
        $custom = Rot_Seo_Settings::meta( $id, 'description' );
        if ( '' !== $custom ) {
            return $custom;
        }
        $post = get_post( $id );
        if ( ! $post ) {
            return '';
        }
        $source = has_excerpt( $id ) ? $post->post_excerpt : $post->post_content;
        $source = wp_strip_all_tags( strip_shortcodes( strip_blocks( $source ) ) );
        $source = trim( preg_replace( '/\s+/u', ' ', $source ) );
        return wp_html_excerpt( $source, 160, '…' );
    }

    public function head() {
        $id = $this->current_post_id();
        if ( ! $id ) {
            return;
        }
        $title = Rot_Seo_Settings::meta( $id, 'title' );
        if ( '' === $title ) {
            $title = wp_get_document_title();
        }
        $description = $this->description( $id );
        $og_title = Rot_Seo_Settings::meta( $id, 'og_title' );
        $og_desc = Rot_Seo_Settings::meta( $id, 'og_desc' );
        $og_title = '' !== $og_title ? $og_title : $title;
        $og_desc = '' !== $og_desc ? $og_desc : $description;
        $image_id = absint( Rot_Seo_Settings::meta( $id, 'og_image_id' ) );
        if ( ! $image_id ) {
            $image_id = get_post_thumbnail_id( $id );
        }
        $image = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
        $url = get_permalink( $id );

        echo "\n<!-- ROT SEO -->\n";
        $this->tag( 'name', 'description', $description );
        $this->tag( 'property', 'og:type', 'post' === get_post_type( $id ) ? 'article' : 'website' );
        $this->tag( 'property', 'og:title', $og_title );
        $this->tag( 'property', 'og:description', $og_desc );
        $this->tag( 'property', 'og:url', $url );
        $this->tag( 'property', 'og:site_name', get_bloginfo( 'name' ) );
        if ( $image ) {
            $this->tag( 'property', 'og:image', $image );
        }
        $this->tag( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );
        $this->tag( 'name', 'twitter:title', $og_title );
        $this->tag( 'name', 'twitter:description', $og_desc );
        if ( $image ) {
            $this->tag( 'name', 'twitter:image', $image );
        }
        echo "<!-- /ROT SEO -->\n";
    }

    private function tag( $attr, $name, $value ) {
        if ( '' === (string) $value || false === $value ) {
            return;
        }
        echo '<meta ' . esc_attr( $attr ) . '="' . esc_attr( $name ) . '" content="' . esc_attr( $value ) . '">' . "\n";
    }
}
