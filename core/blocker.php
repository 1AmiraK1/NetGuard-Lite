<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function netguard_get_active_rules() {
    static $cached_rules = null;

    if ( $cached_rules !== null ) {
        return $cached_rules;
    }

    $raw_items = get_option( 'netguard_blocked_items', [] );
    $active_rules = [];

    if ( is_array( $raw_items ) ) {
        foreach ( $raw_items as $item ) {
            if ( isset($item['url']) && isset($item['active']) ) {
                if ( $item['active'] == true ) { 
                    $active_rules[] = $item['url'];
                }
            } 
            elseif ( is_string($item) ) {
                $active_rules[] = strtolower(trim($item));
            }
        }
    }

    $cached_rules = $active_rules;
    return $cached_rules;
}

function netguard_wildcard_match( $pattern, $host ) {
    $quoted = preg_quote( $pattern, '/' );
    $regex = str_replace( '\*', '.*', $quoted );
    return preg_match( '/^' . $regex . '$/', $host );
}

add_filter( 'pre_http_request', function ( $pre, $args, $url ) {

    if ( empty( $url ) || ! is_string( $url ) ) return $pre;

    $rules = netguard_get_active_rules();
    if ( empty( $rules ) ) return $pre;

    $mode = get_option( 'netguard_block_mode', 'wildcard' );
    
    $request_host = parse_url( $url, PHP_URL_HOST );
    if ( ! $request_host ) return $pre;
    
    $request_host = strtolower( $request_host );

    foreach ( $rules as $rule_pattern ) {
        
        if ( empty($rule_pattern) ) continue;

        if ( $mode === 'wildcard' ) {
            if ( netguard_wildcard_match( $rule_pattern, $request_host ) ) {
                return new WP_Error( 'netguard_blocked', 'Request blocked by NetGuard rule: ' . $rule_pattern );
            }
        } else {
            if ( $request_host === $rule_pattern || substr( $request_host, -strlen( '.' . $rule_pattern ) ) === '.' . $rule_pattern ) {
                return new WP_Error( 'netguard_blocked', 'Request blocked by NetGuard rule: ' . $rule_pattern );
            }
        }
    }

    return $pre;
}, 10, 3 );