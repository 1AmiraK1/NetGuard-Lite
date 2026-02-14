<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return [
    'blocked' => [
        'title'    => __( 'Blocked URLs', 'netguard' ),
        'sections' => [
            'blocked_main' => [
                'title' => __( 'Block HTTP Requests', 'netguard' ),
                'items' => [
                    [
                        'type'  => 'url_list',
                        'key'   => 'netguard_blocked_items',
                        'label' => __( 'Blocked URLs / Hosts', 'netguard' ),
                        'desc'  => __( 'Enter domains (e.g., example.com) or wildcard patterns (e.g., *.ads.com). Use the toggle switch to enable/disable rules without deleting them.', 'netguard' ),
                    ],
                    [
                        'key'     => 'netguard_block_mode',
                        'type'    => 'select',
                        'label'   => __( 'Matching Engine', 'netguard' ),
                        'desc'    => __( 'Wildcard mode allows using * for flexible matching. Host mode is faster but requires exact domain matches.', 'netguard' ),
                        'options' => [
                            'wildcard' => __( 'Wildcard Mode (*.domain.com) - Recommended', 'netguard' ),
                            'host'     => __( 'Exact Host Mode (Legacy)', 'netguard' ),
                        ],
                        'default' => 'wildcard',
                    ],
                ],
            ],
        ],
    ],
];