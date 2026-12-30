<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;
use stdClass;

class PostCards extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Post Cards';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'It displays a number of posts in a card with them main features: thumbnail, excerpt, taxonomies, etc...';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'formatting';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'list-view';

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
            'selectedPosts' => $this->postObjects(),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $postCards = Builder::make('post_cards');

        $postCards
            ->addRepeater('posts')
            ->addPostObject('post_object', [
                'label' => 'Post',
                'instructions' => 'Select post to display on card',
                'required' => 0,
                'conditional_logic' => [],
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
            ])
            ->endRepeater();

        return $postCards->build();
    }

    /**
     * Retrieve the posts.
     *
     * @return WP_POST
     */
    public function postObjects()
    {
        $selected_posts = [];
        if (get_field('posts')) {
            foreach (get_field('posts') as $post) {
                $selected_post            = $post['post_object'];
                if ( empty($selected_post)
                    || !isset($selected_post->ID)
                ){
                    continue;
                }
                $selected_post->permalink = get_permalink($selected_post->ID);
                $selected_post->thumbnail = get_the_post_thumbnail($selected_post->ID, 'large');
                $selected_post->excerpt   = get_the_excerpt($selected_post->ID);

                //Get categories
                $selected_post->categories = get_the_category($selected_post->ID);
                //error_log(print_r($selected_post->categories, true));
                /*
                Array (
                    [0] => WP_Term Object (
                            [term_id] => 11
                            [name] => Design
                            [slug] => design
                            [term_group] => 0
                            [term_taxonomy_id] => 11
                            [taxonomy] => category
                            [description] =>
                            [parent] => 0
                            [count] => 1
                            [filter] => raw
                            [cat_ID] => 11
                            [category_count] => 1
                            [category_description] =>
                            [cat_name] => Design
                            [category_nicename] => design
                            [category_parent] => 0
                        )
                )
                */
                $selected_posts[] = $selected_post;
            }
        }

        return $selected_posts;
    }


    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
