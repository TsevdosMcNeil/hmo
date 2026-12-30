<?php

/**
 * Gutenkit Plugin customisations
 */



 /* 
  * Add editor capabilities for Gutenkit Popups CPT
  *
  * @see https://wordpress.stackexchange.com/questions/211530/how-to-add-capabilities-to-editor-role-for-a-custom-post-type
  */
 function hmo_add_editor_caps_for_gutenkit_popup() {
  // Get the role object for editor
  $editor = get_role( 'editor' );

  if ( ! $editor ) {
      return;
  }

  // Capabilities you want editors to have for this CPT
  $caps = array(
    'publish_popup',
    'edit_popup',
    'delete_popup',
    'read_private_popup',
    'edit_popup',
    'delete_popup',
    'read_popup',
  );

  foreach ( $caps as $cap ) {
      $editor->add_cap( $cap );
  }
}
add_action( 'init', 'hmo_add_editor_caps_for_gutenkit_popup' );



/*
Add "Pop Ups" admin menu for
*
* @see https://www.metaslider.com/docs/overlay-for-vimeo-slides/
*/
function custom_admin_menu_popups() {
    add_menu_page(
        'PopUps', // Page title
        'PopUps', // Menu title
        'edit_posts', // Capability
        'edit.php?post_type=gutenkit-popup',
        '', // No callback needed since it's a link
        'dashicons-tickets-alt',
        25 // Position in menu
    );
}
add_action('admin_menu', 'custom_admin_menu_popups');


/*
* Remove Gutenkit admin menu
*
* @see https://developer.wordpress.org/reference/functions/remove_menu_page/
*/
function remove_gutenkit_menu() {
    remove_menu_page('gutenkit');
}
add_action('admin_menu', 'remove_gutenkit_menu', 999);

