<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    //Check if this is a member custom type
    if (get_post_type() == 'member') {
        return '';
    }
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});



/**
 * Add a class to the <li> element in the WordPress navigation menu.
 *
 * @param array $classes
 * @param  $item
 * @param  $args
 * @return array
 */
add_filter(
    'nav_menu_css_class',
    function (
        $classes,
        $item,
        $args
    ) {
        if ($args->menu_id == 'mobileCollapseMenu') {
            $classes[] = 'w-full
            px-4 py-2
            -ml-4
            rounded-md';
        } else {
            $classes[] = ' nav__item';
        }
        return $classes;
    },
    1,
    3
);


/**
 * Add a class to the <a> element in the WordPress navigation menu.
 *
 * @param array $atts
 * @param $item
 * @param $args
 * @return array
 */
add_filter(
    'nav_menu_link_attributes',
    function (
        $atts,
        $item,
        $args
    ) {
        if ($args->menu_id == 'mobileCollapseMenu') {
            $atts['class'] = 'focus:outline-none';
        } else {
            $atts['class'] = 'inline-block
                px-4 py-2
                text-lg
                font-normal
                no-underline
                rounded-md
            ';
        }

        return $atts;
    },
    1,
    3
);

/**
 * Add custom mime types for font uploads and SVGs
 *
 * @param array $mimes
 * @return array
*/
add_filter(
    'upload_mimes',
    function ($mimes) {
        $mimes['woff']  = 'font/woff';
        $mimes['woff2'] = 'font/woff2';
        $mimes['svg'] = 'image/svg+xml';
        return $mimes;
    }
);


/**
 * Modify block content
 *
 * @param  string
 * @param  array
 *
 * @return string
 */


add_filter('render_block',
    function (
        $block_content,
        $block
    ) {

        //error_log($block['blockName']);
        if (
            !is_admin() &&
            !wp_is_json_request()
        ) {
            //TODO: Enbale loop for Youtube

            if (
                $block['blockName'] === 'core/embed'
            ) {
                //error_log(print_r($block,true));
                //error_log($block['blockName']);
                //error_log($block['innerHTML']);
                //error_log(print_r($block['attrs'],true));
                //error_log($block['attrs']['url']);
                //error_log($block['attrs']['className']);
                //error_log($block_content);
                $blockClass = $block['attrs']['className'];




                /* Vimeo features:
                * - Adding mute button HTML block
                * - Getting settings of URL:
                *    - autoplay
                *    - loop
                *    - hidecontrols
                *   Example:
                *   https://vimeo.com/812092824?autoplay=1&loop=1&hidecontrols=1
                */

                if ( str_contains(
                        $block['innerHTML'],
                        'wp-block-embed-vimeo'
                    )
                ) {

                    //error_log($block['innerHTML']);


                    // Use regex to extract the app_id
                    if (preg_match(
                            '/app_id=(\d+)/',
                            $block['innerHTML'],
                            $matches
                        )
                    ) {
                        $app_id = $matches[1]; // The app_id number

                        // Update the HTML to include the id attribute and player_id in the URL
                        $block['innerHTML'] = preg_replace(
                            '/<iframe([^>]+)src="([^"]+app_id=' . $app_id . '[^"]*)"/',
                            '<iframe id="player_' . $app_id . '"$1src="$2&amp;player_id=player_' . $app_id . '"',
                            $block['innerHTML']
                        );
                    }


                    // Adding autoplay.
                    if (
                        preg_match(
                            '/autoplay=1/i',
                            $block['attrs']['url']
                        )
                        || preg_match(
                            '/is-style-autoplay/',
                            $block['innerHTML']
                        )
                    ) {
                        $block['innerHTML'] = preg_replace(
                            '/src="([^"]*)/',
                            //'$0&amp;background=1&amp;autoplay=1&amp;muted=1',
                            '$0&amp;byline=0&amp;title=0&amp;loop=1',
                            $block['innerHTML']
                        );

                        // Update the HTML to include the data-autoplay attribute
                        $block['innerHTML'] = preg_replace(
                            '/<iframe([^>]*?)>/',
                            '<iframe$1 data-autoplay="true">',
                            $block['innerHTML'],
                            1 // Only replace the first occurrence
                        );

                    }

                    // Adding loop.
                    if( preg_match(
                            '/loop=1/i',
                            $block['attrs']['url']
                        )
                    ) {

                        $block['innerHTML'] = preg_replace(
                            '/src="([^"]*)/',
                            '$0&amp;loop=1',
                            $block['innerHTML']
                        );
                    }


                    // Adding custom controls.
                    if( ! preg_match(
                            '/hidecontrols=1/i',
                            $block['attrs']['url']
                        )
                    ) {
                        $block['innerHTML'] = preg_replace(
                            '/src="([^"]*)/',
                            '$0&amp;controls=0',
                            $block['innerHTML']
                        );

                        $block['innerHTML'] = str_replace(
                            '</div></figure>',
                            '</div>
                            <div class="vimeo-controls absolute">
                                <button class="btn vimeo-control play">Play</button>
                                <button class="btn vimeo-control pause hidden">Pause</button>
                                <button class="btn vimeo-control mute hidden">Mute</button>
                                <button class="btn vimeo-control unmute">Unmute</button>
                            </div></figure>',
                            $block['innerHTML']
                        );
                    }


                    //error_log($block['innerHTML']);
                    $block_content = $block['innerHTML'];
                }

                /* Youtube features:
                * - Adding API controls
                * - Add autoplay
                *   Example:
                *   https://www.youtube.com/watch?v=r-kqyO0oJaA&autoplay=1&mute=1&loop=1
                */

                if ( str_contains(
                    $block['innerHTML'],
                    'wp-block-embed-youtube'
                    )
                ) {

                    $youurl = $block['attrs']['url'];
                    //error_log(print_r($youurl,true));

                    if ( str_contains(
                            $blockClass,
                            'autoplay'
                        )
                        || str_contains(
                            $youurl,
                            'autoplay=1'
                        )
                    ) {
                        $block['innerHTML'] = str_replace(
                            'feature=oembed" ',
                            'feature=oembed&autoplay=1&mute=1&controls=0&modestbranding&rel=0" ', //Enable Autoplay and remove controls
                            $block['innerHTML']
                        );
                    }

                    if ( str_contains(
                        $youurl,
                        'loop=1'
                        )
                    ) {
                        $block['innerHTML'] = str_replace(
                            'feature=oembed" ',
                            'feature=oembed&loop=1" ', //Enable Loop (Not working)
                            $block['innerHTML']
                        );
                    }

                    /* Enable API
                    $block['innerHTML'] = str_replace(
                        '<iframe ',
                        '<iframe id="existing-iframe-example" ', //Add ID (this is an example)
                        $block['innerHTML']
                    );
                    $block['innerHTML'] = str_replace(
                        'feature=oembed" ',
                        'feature=oembed&enablejsapi=1" style="border: solid 4px #37474F" ', //Enable API
                        $block['innerHTML']
                    );

                    $block['innerHTML'] = str_replace(
                        '</iframe>', //Add a custom button
                        "</iframe>
                        <div class='video-controls'>
                            <button class='btn video-control play'>Play</button>
                        </div>

                        ",
                        $block['innerHTML']
                    );
                    */

                    $block_content = $block['innerHTML'];
                }

            }
        }

        return $block_content;
    },
    null,
    2
);


/*
 * Replaces a custom URL placeholder '#latestpost' with the URL to the latest post
 *
 * @see https://alex.blog/2011/09/20/code-snippet-add-a-link-to-latest-post-to-wordpress-nav-menu/
 *
 * @param [type] $items
 * @param [type] $menu
 * @param [type] $args
 * @return void
 */
add_filter(
    'wp_get_nav_menu_items',
    function (
        $items,
        $menu,
        $args
    ) {

        foreach ( $items as $item ) {

            if ( 'Custom Link' != $item->type_label
                || 'Latest Post' != $item->post_title
            )
                continue;

            $latestpost = get_posts( ['numberposts' => 1] );

            if ( empty( $latestpost ) )
                continue;

            $item->url = get_permalink( $latestpost[0]->ID );
        }

        return $items;
    },
    10,
    3
);

