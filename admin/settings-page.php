<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once NETGUARD_PATH . 'admin/settings-render.php';

add_action( 'admin_menu', function () {
    add_options_page(
        'NetGuard',
        'NetGuard',
        'manage_options',
        'netguard',
        'netguard_settings_page'
    );
} );

function netguard_settings_page() {

    $config = require NETGUARD_PATH . 'admin/settings-config.php';
    $active_tab = 'blocked';

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
        check_admin_referer( 'netguard_save_settings' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'You are not allowed to perform this action.', 'netguard' ) );
        }

        netguard_save_settings( $config, $active_tab );

        add_settings_error(
            'netguard_optimizer', // Setting slug
            'settings_saved',
            __( 'Settings saved successfully.', 'netguard' ),
            'updated'
        );
    }

    ?>
    <div class="wrap">
        <h1><?php echo esc_html__( 'NetGuard', 'netguard' ); ?></h1>
        <?php settings_errors( 'netguard_optimizer' ); ?>
        <?php netguard_render_tabs( $config, $active_tab ); ?>
        <form method="post">
            <?php wp_nonce_field( 'netguard_save_settings' ); ?>
            <?php netguard_render_tab_content( $config, $active_tab ); ?>
            <?php submit_button( __( 'Save Settings', 'netguard' ) ); ?>
        </form>
    </div>
    <?php
}

function netguard_save_settings( $config, $active_tab ) {
    
    if ( ! isset( $config[ $active_tab ] ) ) return;
    $tab = $config[ $active_tab ];

    foreach ( $tab['sections'] as $section ) {
        foreach ( $section['items'] as $field ) {
            $key  = $field['key'];
            $type = isset( $field['type'] ) ? $field['type'] : 'text';

            if ( $type === 'url_list' ) {
                if ( isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ) {
                    
                    $processed_items = [];
                    $raw_items = $_POST[ $key ]; 

                    foreach ($raw_items as $item) {
                        if (empty($item['url'])) continue;

                        // Performance: Clean data at save time
                        $clean_url = strtolower(trim(sanitize_text_field($item['url'])));
                        $clean_url = preg_replace('#^https?://#', '', $clean_url);
                        $clean_url = rtrim($clean_url, '/');

                        $is_active = isset($item['active']) && $item['active'] === '1' ? true : false;

                        $processed_items[] = [
                            'url'    => $clean_url,
                            'active' => $is_active
                        ];
                    }
                    
                    update_option( $key, array_values($processed_items) );

                } else {
                    update_option( $key, [] );
                }
            }
            elseif ( $type === 'select' && isset( $_POST[ $key ] ) ) {
                $val = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
                update_option( $key, $val );
            }
        }
    }
}