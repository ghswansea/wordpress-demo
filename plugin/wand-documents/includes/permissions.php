<?php
/**
 * Permissions for Wand Documents
 */

/**
 * Check if user can edit documents
 */
function wand_documents_can_edit() {
    return current_user_can('edit_posts');
}

/**
 * Check if user can manage documents
 */
function wand_documents_can_manage() {
    return current_user_can('manage_options');
}