<?php
/**
 * Post Types for Wand Documents
 */

add_action('init', function () {
    register_post_type('document', [
        'label' => 'Documents',
        'public' => true,
        'show_in_rest' => true,
        'supports' => [
            'title',
            'editor'
        ]
    ]);
});