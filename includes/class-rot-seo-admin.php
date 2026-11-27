<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Rot_Seo_Admin {
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'menu' ] );
        add_action( 'add_meta_boxes', [ $this, 'metaboxes' ] );
        add_action( 'save_post', [ $this, 'save_post' ], 10, 2 );
        add_action( 'admin_enqueue_scripts', [ $this, 'assets' ] );
        add_action( 'admin_post_rot_seo_save_settings', [ $this, 'save_settings' ] );
    }

    public function menu() {
        add_menu_page( 'ROT Settings', 'ROT Settings', 'manage_options', 'rot-settings', [ $this, 'settings_page' ], 'dashicons-admin-tools', 81 );
        add_submenu_page( 'rot-settings', 'SEO', 'SEO', 'manage_options', 'rot-settings', [ $this, 'settings_page' ] );
    }

    public function metaboxes() {
        foreach ( Rot_Seo_Settings::supported_post_types() as $type ) {
            add_meta_box( 'rot-seo-meta', 'ROT SEO & Social', [ $this, 'render_metabox' ], $type->name, 'side', 'default', [ '__back_compat_meta_box' => false ] );
        }
    }

    public function render_metabox( $post ) {
        wp_nonce_field( 'rot_seo_save_meta', 'rot_seo_nonce' );
        $fields = [
            'title'       => 'SEO Title',
            'description' => 'Meta Description',
            'og_title'    => 'Open Graph Title',
            'og_desc'     => 'Open Graph Description',
        ];
        echo '<div class="rot-seo-fields">';
        foreach ( $fields as $key => $label ) {
            $value = Rot_Seo_Settings::meta( $post->ID, $key );
            echo '<p><label for="rot-seo-' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label>';
            if ( in_array( $key, [ 'description', 'og_desc' ], true ) ) {
                echo '<textarea class="widefat" rows="3" id="rot-seo-' . esc_attr( $key ) . '" name="rot_seo[' . esc_attr( $key ) . ']">' . esc_textarea( $value ) . '</textarea>';
            } else {
                echo '<input class="widefat" type="text" id="rot-seo-' . esc_attr( $key ) . '" name="rot_seo[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '">';
            }
            echo '</p>';
        }
        $image_id = absint( Rot_Seo_Settings::meta( $post->ID, 'og_image_id' ) );
        echo '<p><strong>Open Graph Bild</strong></p><div class="rot-seo-image-preview">';
        if ( $image_id ) {
            echo wp_get_attachment_image( $image_id, 'thumbnail' );
        }
        echo '</div><input type="hidden" id="rot-seo-image-id" name="rot_seo[og_image_id]" value="' . esc_attr( $image_id ) . '">';
        echo '<p><button type="button" class="button" id="rot-seo-image-select">Bild wählen</button> <button type="button" class="button" id="rot-seo-image-remove">Entfernen</button></p>';
        $choice = Rot_Seo_Settings::robots_choice( $post->ID );
        $default = Rot_Seo_Settings::default_noindex( $post->post_type );
        echo '<hr><p><strong>Suchmaschinen-Indexierung</strong></p>';
        echo '<p><label><input type="checkbox" name="rot_seo[noindex]" value="1"' . checked( $choice, 'noindex', false ) . '> Diese Seite auf noindex setzen</label></p>';
        if ( $default ) {
            echo '<p><label><input type="checkbox" name="rot_seo[force_index]" value="1"' . checked( $choice, 'index', false ) . '> Ausnahme: trotz Post-Type-Standard indexieren</label></p>';
            echo '<p class="description">Dieser Post Type ist standardmäßig auf noindex gesetzt. Für eine Ausnahme nur die zweite Checkbox aktivieren.</p>';
        } else {
            echo '<p class="description">Nicht angehakt: Indexierung gemäß WordPress-Einstellungen. Eine Suchmaschinen-Aufnahme ist nicht garantiert.</p>';
        }
        echo '</div>';
    }

    public function assets( $hook ) {
        if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
            return;
        }
        $screen = get_current_screen();
        if ( ! $screen || ! isset( Rot_Seo_Settings::supported_post_types()[ $screen->post_type ] ) ) {
            return;
        }
        wp_enqueue_media();
        wp_enqueue_script( 'rot-seo-admin', ROT_SEO_URL . 'assets/admin.js', [ 'jquery' ], ROT_SEO_VERSION, true );
        wp_enqueue_style( 'rot-seo-admin', ROT_SEO_URL . 'assets/admin.css', [], ROT_SEO_VERSION );
    }

    public function save_post( $post_id, $post ) {
        if ( ! isset( $_POST['rot_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rot_seo_nonce'] ) ), 'rot_seo_save_meta' ) ) {
            return;
        }
        if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
        if ( ! isset( Rot_Seo_Settings::supported_post_types()[ $post->post_type ] ) ) {
            return;
        }
        $data = isset( $_POST['rot_seo'] ) && is_array( $_POST['rot_seo'] ) ? wp_unslash( $_POST['rot_seo'] ) : [];
        foreach ( [ 'title', 'description', 'og_title', 'og_desc' ] as $key ) {
            $raw = isset( $data[ $key ] ) && is_scalar( $data[ $key ] ) ? $data[ $key ] : '';
            $value = sanitize_text_field( $raw );
            $meta_key = Rot_Seo_Settings::META_PREFIX . $key;
            if ( '' === $value ) {
                delete_post_meta( $post_id, $meta_key );
            } else {
                update_post_meta( $post_id, $meta_key, $value );
            }
        }
        $image_id = isset( $data['og_image_id'] ) ? absint( $data['og_image_id'] ) : 0;
        if ( $image_id && wp_attachment_is_image( $image_id ) ) {
            update_post_meta( $post_id, Rot_Seo_Settings::META_PREFIX . 'og_image_id', $image_id );
        } else {
            delete_post_meta( $post_id, Rot_Seo_Settings::META_PREFIX . 'og_image_id' );
        }
        // Explicit noindex wins; otherwise an optional per-post override of a type default.
        $choice = ! empty( $data['noindex'] ) ? 'noindex' : ( ! empty( $data['force_index'] ) && Rot_Seo_Settings::default_noindex( $post->post_type ) ? 'index' : 'inherit' );
        if ( 'inherit' === $choice ) {
            delete_post_meta( $post_id, Rot_Seo_Settings::META_PREFIX . 'robots' );
        } else {
            update_post_meta( $post_id, Rot_Seo_Settings::META_PREFIX . 'robots', $choice );
        }
    }

    public function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        echo '<div class="wrap"><h1>ROT Settings – SEO</h1><p>Standardmäßig noindex für ausgewählte Post Types. Individuelle Ausnahmen kannst du direkt in der Seiten-Sidebar setzen.</p>';
        if ( isset( $_GET['updated'] ) ) {
            echo '<div class="notice notice-success is-dismissible"><p>Einstellungen gespeichert.</p></div>';
        }
        echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
        echo '<input type="hidden" name="action" value="rot_seo_save_settings">';
        wp_nonce_field( 'rot_seo_save_settings' );
        echo '<table class="widefat striped" style="max-width:780px"><thead><tr><th>Post Type</th><th>Standard: noindex</th></tr></thead><tbody>';
        foreach ( Rot_Seo_Settings::setting_post_types() as $type ) {
            echo '<tr><td><strong>' . esc_html( $type->labels->name ) . '</strong><br><code>' . esc_html( $type->name ) . '</code>';
            if ( ! $type->public ) {
                echo ' <em>(nicht öffentlich)</em>';
            }
            echo '</td><td><label><input type="checkbox" name="noindex_types[' . esc_attr( $type->name ) . ']" value="1"' . checked( Rot_Seo_Settings::default_noindex( $type->name ), true, false ) . '> Standardmäßig nicht indexieren</label></td></tr>';
        }
        echo '</tbody></table>';
        submit_button( 'Speichern' );
        echo '</form></div>';
    }

    public function save_settings() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Keine Berechtigung.' );
        }
        check_admin_referer( 'rot_seo_save_settings' );
        $raw = isset( $_POST['noindex_types'] ) && is_array( $_POST['noindex_types'] ) ? wp_unslash( $_POST['noindex_types'] ) : [];
        $settings = [];
        foreach ( Rot_Seo_Settings::setting_post_types() as $type ) {
            if ( isset( $raw[ $type->name ] ) && '1' === (string) $raw[ $type->name ] ) {
                $settings[ $type->name ] = 1;
            }
        }
        update_option( Rot_Seo_Settings::OPTION, $settings, false );
        wp_safe_redirect( add_query_arg( [ 'page' => 'rot-settings', 'updated' => '1' ], admin_url( 'admin.php' ) ) );
        exit;
    }
}
