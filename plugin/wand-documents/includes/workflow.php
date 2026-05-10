<?php
/**
 * Workflow for Wand Documents
 */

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