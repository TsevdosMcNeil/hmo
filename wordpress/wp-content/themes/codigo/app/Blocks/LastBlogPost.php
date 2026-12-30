<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class LastBlogPost extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Last Blog Post';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'It displays the last post featured image, title, category and link.';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'formatting';

    /**
     * The block icon.
     * @see https://wphelpers.dev/icons
     * @see https://iconduck.com/sets/wordpress-gutenberg-icons
     * @see https://developer.wordpress.org/resource/dashicons/
     *
     * @var string|array
     */
    public $icon = 'cover-image';

    /**
     * The block keywords.
     *
     * @var array
     */
    public $keywords = [];

    /**
     * The block post type allow list.
     *
     * @var array
     */
    public $post_types = [];

    /**
     * The parent block type allow list.
     *
     * @var array
     */
    public $parent = [];

    /**
     * The ancestor block type allow list.
     *
     * @var array
     */
    public $ancestor = [];

    /**
     * The default block mode.
     *
     * @var string
     */
    public $mode = 'preview';

    /**
     * The default block alignment.
     *
     * @var string
     */
    public $align = '';

    /**
     * The default block text alignment.
     *
     * @var string
     */
    public $align_text = '';

    /**
     * The default block content alignment.
     *
     * @var string
     */
    public $align_content = '';

    /**
     * The supported block features.
     *
     * @var array
     */
    public $supports = [
        'align' => true,
        'align_text' => false,
        'align_content' => false,
        'full_height' => false,
        'anchor' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => true,
        'color' => [
            'background' => true,
            'text' => true,
            'gradient' => true,
        ],
    ];

    /**
     * The block styles.
     *
     * @var array
     */
    public $styles = ['light', 'dark'];


    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        return [
            'selectedPost' => $this->postObject(),
        ];
    }

    /**
     * The block field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     */
    public function fields(): array
    {
        $lastBlogPost = Builder::make('last_blog_post');

        $lastBlogPost->addTrueFalse('manual_post', [
            'label' => 'Select post manually',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => [],
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'message' => '',
            'default_value' => 0,
            'ui' => 0,
            'ui_on_text' => '',
            'ui_off_text' => '',
        ]);

        $lastBlogPost->addPostObject('manual_post_object', [
            'label' => 'Post',
            'instructions' => 'Select post to display on card',
            'required' => 0,
            'conditional_logic' => [
                'field' => 'manual_post',
                'operator' => '==',
                'value' => 1,
            ],
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'post_type' => ['post'],
            'taxonomy' => [],
            'allow_null' => 0,
            'multiple' => 0,
            'return_format' => 'object',
            'ui' => 1,
        ]);

        $lastBlogPost->addColorPicker('arrow_background_colour', [
            'label' => 'Arrow background colour',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => [],
            'enable_opacity' => 0,
            'return_format' => 'string',
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'default_value' => '',
        ]);

        return $lastBlogPost->build();
    }

    /**
     * Retrieve the post.
     *
     * @return WP_POST
     */
    public function postObject()
    {
        $selected_post = null;

        if ( get_field('manual_post')
            && get_field('manual_post_object')
        ) {
            $selected_post = get_field('manual_post_object');
        } else {
            $args = [
                'post_type'      => 'post',
                'posts_per_page' => 1,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ];

            $query = new \WP_Query($args);

            if ($query->have_posts()) {
                $query->the_post();
                $selected_post = $query->post;
            }
        }

        if ($selected_post) {
            $selected_post->permalink = get_permalink($selected_post->ID);
            $selected_post->thumbnail = get_the_post_thumbnail(
                $selected_post->ID,
                'large',
                ['class' => 'rounded aspect-[3/2]']
            );
            //$selected_post->excerpt   = get_the_excerpt($selected_post->ID);

            $words = explode(' ', $selected_post->post_title);
            $selected_post->lastword = array_pop($words);
            array_splice( $words, -1 );
            $selected_post->post_title = implode( " ", $words );
            $selected_post->categories = get_the_category($selected_post->ID);

            if(get_field('arrow_background_colour')) {
                $selected_post->arrow_background_colour = get_field('arrow_background_colour');
            }

            //error_log(print_r($selected_post, true));

        }

        return $selected_post;
    }


    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
