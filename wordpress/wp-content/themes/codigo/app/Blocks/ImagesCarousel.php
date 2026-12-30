<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;
use stdClass;

class ImagesCarousel extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Images Carousel';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'A simple Images Carousel block.';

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
    public $icon = 'slides';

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
            'carousel' => $this->carousel(),
        ];
    }

    /**
     * The block field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     */
    public function fields(): array
    {
        $imagesCarousel = Builder::make('images_carousel');

        $imagesCarousel
            ->addRepeater('slides', [
                'label' => 'Images',
                'layout' => 'block',
                'collapsed' => 'caption',
                'button_label' => 'Add image',
            ])->addImage('image', [
                    'label' => 'Image',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => [],
                    'wrapper' => [
                        'width' => '100%',
                        'class' => '',
                        'id' => '',
                    ],
                    'return_format' => 'id',
                    'preview_size' => 'thumbnail',
                    'library' => 'all',
                    'min_width' => '',
                    'min_height' => '',
                    'min_size' => '',
                    'max_width' => '',
                    'max_height' => '',
                    'max_size' => '',
                    'mime_types' => '',
                ])
                ->addText('caption', [
                    'label' => 'Caption',
                    'instructions' => '',
                    'required' => 0,
                    'wrapper' => [
                        'width' => '100%',
                        'class' => '',
                        'id' => '',
                    ],
                    'default_value' => '',
                    'placeholder' => '',
                    'prepend' => '',
                    'append' => '',
                    'maxlength' => '',
                ])
            ->endRepeater()->addSelect('items', [
                'label' => 'Images to Show',
                'instructions' => 'Number of images to show in desktop (in mobile will be 1 always)',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    "1",
                    "2",
                    "3",
                    "4",
                ],
                'default_value' => ["1"],
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 0,
                'ajax' => 0,
                'return_format' => 'value',
                'placeholder' => '',
            ])
            ->addTrueFalse('autoplay', [
                'label' => 'Autoplay',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '!w-1/2',
                    'id' => '',
                ],
                'message' => '',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])
            ->addSelect('transition', [
                'label' => 'Transition',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '!w-1/2',
                    'id' => '',
                ],
                'choices' => [
                    "carousel",
                    "gallery"
                ],
                'default_value' => ["carousel"],
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 0,
                'ajax' => 0,
                'return_format' => 'value',
                'placeholder' => '',
            ])
            ->addTrueFalse('navigation', [
                'label' => 'Navitation dots',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '!w-1/2',
                    'id' => '',
                ],
                'message' => '',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])
            ->addTrueFalse('arrows', [
                'label' => 'Navitation arrows',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '!w-1/2',
                    'id' => '',
                ],
                'message' => '',
                'default_value' => 0,
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])
            ->addColorPicker('nav_color', [
                'label' => 'Navigation Colour',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'navigation',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                    [
                        [
                            'field' => 'arrows',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                ],
                'enable_opacity' => 0,
                'return_format' => 'string',
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
            ])
            ->addColorPicker('nav_active_color', [
                'label' => 'Navigation Active Colour',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'navigation',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                    [
                        [
                            'field' => 'arrows',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                ],
                'enable_opacity' => 0,
                'return_format' => 'string',
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
            ]);

        return $imagesCarousel->build();
    }

    /**
     * Retrieve the slides.
     *
     * @return array
     */
    public function carousel()
    {
        $carousel = new stdClass();
        $carousel->items            = get_field('items');
        $carousel->autoplay         = get_field('autoplay');
        $carousel->navigation       = get_field('navigation');
        $carousel->arrows           = get_field('arrows');
        $carousel->transition       = get_field('transition');
        $carousel->nav_color        = get_field('nav_color');
        $carousel->nav_active_color = get_field('nav_active_color');
        $carousel->slides           = get_field('slides');
        $carousel->id               = 'tns' . time();

        return $carousel;
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
