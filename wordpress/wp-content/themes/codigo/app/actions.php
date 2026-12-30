<?php

/**
 * Theme action hooks.
 */

namespace App;

/**
 * Fires once a post has been saved.
 *
 * @see https://developer.wordpress.org/reference/hooks/save_post_post-post_type/
*/
/*
add_action(
    'save_post_post',
    function (
        $post_ID,
        $post,
        $update
    ) {
        $author_id=$post->post_author;
        $author_name = get_the_author_meta( 'display_name' , $author_id );
        error_log(
            'Post ID: ' . $post_ID . ' | Post Title: ' . $post->post_title . ' | Post Author: ' . $author_name
        );
    },
    10,
    3
);
*/


/**
 * Remove plugin actions.
 *
 * @desc Make sure this remove_action call is executed after the plugin has loaded.
 * To avoid the remove_action is being called with a different instance of the one used to add the action,
 * we will use the global variable $wp_filter to find the instance of the class that added the action.
*/
add_action('init', function () {

    global $wp_filter;
    if (isset($wp_filter['wp_head'])) {
        //error_log(print_r($wp_filter['wp_head'],true));
        foreach ($wp_filter['wp_head']->callbacks as $priority => $callbacks) {
            foreach ($callbacks as $callback) {
                if ( is_array($callback['function'])
                    && is_object($callback['function'][0])
                ) {
                    $object = $callback['function'][0];

                    // Remove Eventbrite Widget action that adds meta tags to the head
                    if (get_class($object) === 'WidgetForEventbriteAPI\FrontEnd\FrontEnd') {
                        //error_log('Found instance of WidgetForEventbriteAPI FrontEnd');
                        remove_action(
                            'wp_head',
                            array($object, 'wfea_generate_meta_for_social_media'),
                            $priority
                        );
                        //error_log('Removed action wfea_generate_meta_for_social_media');
                    }
                }
            }
        }
    }
}, 0); // Ensure this runs early enough to remove the action


/**
 * Create custom reusable blocks.
 *
 * @return void
 */
add_action(
    'init',
    function () {
        // Define the reusable blocks
        $blocks = array(
            array(
                'name'        => 'calculators-sidebar-block',
                'title'       => 'Calculator Sidebar Block',
                'content'     => '<!-- wp:paragraph --><p>' . __( 'This is the Calculator Sidebar Block', 'codigo' ) . '</p><!-- /wp:paragraph -->',
            ),
            array(
                'name'        => 'projects-sidebar-block',
                'title'       => 'Project Sidebar Block',
                'content'     => '<!-- wp:paragraph --><p>' . __( 'This is the Project Sidebar Block', 'codigo' ) . '</p><!-- /wp:paragraph -->',
            ),
            array(
                'name'        => 'single-post-sidebar-right-block',
                'title'       => 'Guide Post Right Sidebar Block',
                'content'     => '<!-- wp:paragraph --><p>' . __( 'Guide Post Right Sidebar Block', 'codigo' ) . '</p><!-- /wp:paragraph -->',
            ),
            array(
                'name'        => 'preloader-block',
                'title'       => 'Preloader Block',
                'content'     => '<!-- wp:paragraph --><p>' . __( 'Preloader Block', 'codigo' ) . '</p><!-- /wp:paragraph -->',
            )
        );

        foreach ($blocks as $block) {
            // Check if the reusable block already exists
            $existing_block = get_posts(array(
                'post_type' => 'wp_block',
                'name'      => $block['name'],
                'post_status' => 'publish',
                'numberposts' => 1,
            ));

            if (empty($existing_block)) {
                // Create the reusable block
                $reusable_block = array(
                    'post_title'   => $block['title'],
                    'post_content' => $block['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'wp_block',
                    'post_name'    => $block['name'],
                );

                wp_insert_post($reusable_block);
            }
        }
    }
);
