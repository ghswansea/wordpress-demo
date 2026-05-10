<?php
/*
Plugin Name: WAND Documents
Description: Internal CMS documents
Version: 1.0
*/

// créer une API pour gérer du contenu 
// ajouter authentification/permissions 
// exposer des données pour le front 
// intégrer un module WordPress 
// corriger un workflow CMS

defined('ABSPATH') || exit;

// Post Types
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

add_action('rest_api_init', function () {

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

});

// Workflow
// hook into the save_post action for the document post type
// Version1 for save_post action: only update post meta, without changing post status
/* add_action(
    'save_post_document',
    function ($post_id, $post) {

        // avoid autosave

        if (
            defined('DOING_AUTOSAVE')
            && DOING_AUTOSAVE
        ) {
            return;
        }

        $title = $post->post_title;

        // simple rule:
        // if title contains "Security"

        if (
            str_contains(
                $title,
                'Security'
            )
        ) {

            update_post_meta(
                $post_id,
                'workflow_status',
                'pending_review'
            );

        } else {

            update_post_meta(
                $post_id,
                'workflow_status',
                'published'
            );
        }
    },
    10,
    2
); */

add_action('rest_api_init', function () {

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
});

// Ajouter authentification / permissions
// Objectif : seuls les utilisateurs connectés peuvent créer un document.
add_action('rest_api_init', function () {

    register_rest_route('wand/v1', '/documents', [
        'methods' => 'POST',

        'permission_callback' => function () {
            return current_user_can('edit_posts');
        },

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
});

// frontend display of documents publicly available
add_action('rest_api_init', function () {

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

// Intégrer un module WordPress

// Exemple : ajouter un champ métier department.
// Metadata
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

// Corriger un workflow CMS

// Problème : les documents “Security” doivent passer en pending_review.
// Version2: save_post action: update post meta, and changing post status
/* add_action('save_post_document', function ($post_id, $post) {

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if ($post->post_type !== 'document') {
        return;
    }

    $title = $post->post_title;

    if (str_contains($title, 'Security')) {

        update_post_meta(
            $post_id,
            'workflow_status',
            'pending_review'
        );

        // The dangerous recursion comes from THIS!!!
        // When we update the post status to pending, it triggers save_post action again, 
        // which can lead to an infinite loop.
        wp_update_post([
            'ID' => $post_id,
            'post_status' => 'pending'
        ]);

    } else {

        update_post_meta(
            $post_id,
            'workflow_status',
            'published'
        );
    }

}, 10, 2); */

// Refactor code: version1 and version2, reasons as follows:
// remove duplicated rules
// centralize business logic
// prevent event conflicts
// protect against recursion
function wand_workflow_handler($post_id, $post)
{
    if (
        defined('DOING_AUTOSAVE')
        && DOING_AUTOSAVE
    ) {
        return;
    }

    if ($post->post_type !== 'document') {
        return;
    }

    // SECURITY DOCUMENTS

    if (str_contains($post->post_title, 'Security')) {

        update_post_meta(
            $post_id,
            'workflow_status',
            'pending_review'
        );

        remove_action(
            'save_post_document',
            'wand_workflow_handler',
            10
        );

        wp_update_post([
            'ID' => $post_id,
            'post_status' => 'pending'
        ]);

        add_action(
            'save_post_document',
            'wand_workflow_handler',
            10,
            2
        );

    } else {

        update_post_meta(
            $post_id,
            'workflow_status',
            'published'
        );
    }
}

add_action(
    'save_post_document',
    'wand_workflow_handler',
    10,
    2
);

// Permissions
// Permissions are handled in the REST API permission_callback above.
// Only users with 'edit_posts' capability can create documents.
