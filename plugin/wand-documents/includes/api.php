<?php
/**
 * REST API for Wand Documents
 */

add_action('rest_api_init', function () {
    // Security documents endpoint
    register_rest_route(
        'wand/v1',
        '/security-documents',
        [
            'methods' => 'GET',
            'callback' => function () {
                $query = new WP_Query([
                    'post_type' => 'document',
                    'post_status' => 'any'
                ]);

                $documents = [];

                foreach ($query->posts as $post) {
                    $documents[] = [
                        'id' => $post->ID,
                        'title' => $post->post_title
                    ];
                }

                return $documents;
            }
        ]
    );

    // Get all documents
    register_rest_route('wand/v1', '/documents', [
        'methods' => 'GET',
        'callback' => function () {
            $query = new WP_Query([
                'post_type' => 'document',
                'post_status' => 'any'
            ]);

            $result = [];

            foreach ($query->posts as $post) {
                $result[] = [
                    'id' => $post->ID,
                    'title' => $post->post_title,
                    'status' => $post->post_status,
                    'workflow_status' => get_post_meta($post->ID, 'workflow_status', true),
                    'department' => get_post_meta($post->ID, 'department', true),
                    'confidentiality' => get_post_meta($post->ID, 'confidentiality', true),
                ];
            }

            return $result;
        }
    ]);

    // Create document (with permissions)
    register_rest_route('wand/v1', '/documents', [
        'methods' => 'POST',
        'permission_callback' => 'wand_documents_can_edit',
        'callback' => function (WP_REST_Request $request) {
            $title = $request->get_param('title');
            $content = $request->get_param('content');

            if (empty($title)) {
                return new WP_Error(
                    'missing_title',
                    'Title is required',
                    ['status' => 400]
                );
            }

            $post_id = wp_insert_post([
                'post_type' => 'document',
                'post_title' => $title,
                'post_content' => $content,
                'post_status' => 'draft'
            ]);

            return [
                'id' => $post_id,
                'message' => 'Document created'
            ];
        }
    ]);

    // Public documents
    register_rest_route('wand/v1', '/public-documents', [
        'methods' => 'GET',
        'callback' => function () {
            $query = new WP_Query([
                'post_type' => 'document',
                'post_status' => 'publish'
            ]);

            $documents = [];

            foreach ($query->posts as $post) {
                $documents[] = [
                    'id' => $post->ID,
                    'title' => $post->post_title,
                    'content' => apply_filters('the_content', $post->post_content),
                    'url' => get_permalink($post->ID),
                ];
            }

            return $documents;
        }
    ]);
});