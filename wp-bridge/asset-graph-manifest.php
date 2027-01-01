<?php
/**
 * Plugin Name: WP Asset Graph Manifest Bridge
 * Description: Exposes enqueued $wp_scripts and $wp_styles handles as JSON for wp-asset-graph-compiler.
 * Author: GPLStudio (https://gplstudio.com)
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define this in wp-config.php: define('WP_ASSET_GRAPH_TOKEN', 'your-secret-token');
add_action( 'wp_footer', function () {
    if ( ! defined( 'WP_ASSET_GRAPH_TOKEN' ) || empty( $_GET['asset_graph_token'] ) ) {
        return;
    }

    if ( ! hash_equals( WP_ASSET_GRAPH_TOKEN, sanitize_text_field( wp_unslash( $_GET['asset_graph_token'] ) ) ) ) {
        return;
    }

    global $wp_scripts, $wp_styles;

    $extract = static function ( $registry ) {
        $items = [];
        if ( empty( $registry->done ) ) {
            return $items;
        }
        foreach ( $registry->done as $handle ) {
            if ( empty( $registry->registered[ $handle ] ) ) {
                continue;
            }
            $obj = $registry->registered[ $handle ];
            if ( empty( $obj->src ) ) {
                continue;
            }
            $items[] = [
                'handle' => $handle,
                'src'    => $obj->src,
                'deps'   => (array) $obj->deps,
            ];
        }
        return $items;
    };

    $route_type = 'other';
    if ( is_front_page() ) {
        $route_type = 'front_page';
    } elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
        $route_type = 'checkout';
    } elseif ( function_exists( 'is_cart' ) && is_cart() ) {
        $route_type = 'cart';
    } elseif ( function_exists( 'is_product' ) && is_product() ) {
        $route_type = 'product';
    } elseif ( function_exists( 'is_shop' ) && is_shop() ) {
        $route_type = 'shop';
    }

    $payload = [
        'route_type' => $route_type,
        'scripts'    => $extract( $wp_scripts ),
        'styles'     => $extract( $wp_styles ),
    ];

    echo '<script id="wp-asset-graph-manifest" type="application/json">' . wp_json_encode( $payload ) . '</script>';
}, 9999 );
