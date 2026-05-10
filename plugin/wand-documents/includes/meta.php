<?php
/**
 * Metadata for Wand Documents
 */

add_action('init', function () {
    register_post_meta('document', 'department', [
        'type' => 'string',
        'single' => true,
        'show_in_rest' => true
    ]);

    register_post_meta('document', 'confidentiality', [
        'type' => 'string',
        'single' => true,
        'show_in_rest' => true
    ]);
});