<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class SidebarMenu extends Field
{
    /**
     * The field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {
        $sidebarMenu = Builder::make('sidebar_menu', [
            'title' => 'Jump Menu',
            'layout' => 'block',
        ]);

        $sidebarMenu
            ->setLocation('post_type', '==', 'post');

        $sidebarMenu
            ->addSelect('sidebar_menu', [
                'label' => 'Jump Menu',
                'instructions' => 'Important: This element will appear below the first H2 in the content. If no H2 exists, it will be added to the end of the content.',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '25%',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    'repeater' => 'Repeater',
                    'wysiwyg' => 'WYSIWYG',
                    'none' => 'None',
                ],
                'default_value' => [
                    'none' => 'None'
                ],
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 0,
                'ajax' => 0,
                'return_format' => 'value',
                'placeholder' => '',
            ])
            ->addRepeater('sidebar_menu_repeater', [
                'label' => 'Menu',
                'layout' => 'block',
                'button_label' => 'Add Item',
                'rows_per_page' => 20,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'sidebar_menu',
                            'operator' => '==',
                            'value' => 'repeater',
                        ],
                    ],
                ],
                'wrapper' => [
                    'width' => '75%',
                    'class' => '',
                    'id' => '',
                ],
            ])
                ->addText('title', [
                    'label' => 'Title',
                    'required' => 0,
                    'wrapper' => [
                        'width' => '40%',
                        'class' => '',
                        'id' => '',
                    ],
                ])
                ->addText('anchor_link', [
                    'label' => 'Anchor link',
                    'required' => 0,
                    'wrapper' => [
                        'width' => '40%',
                        'class' => '',
                        'id' => '',
                    ],
                    'prepend' => '#',
                ])
                ->addTrueFalse('is_submenu', [
                    'label' => 'Has submenu?',
                    'instructions' => '',
                    'required' => 0,
                    'conditional_logic' => [],
                    'wrapper' => [
                        'width' => '20%',
                        'class' => '',
                        'id' => '',
                    ],
                    'message' => '',
                    'default_value' => 0,
                    'ui' => 0,
                    'ui_on_text' => '',
                    'ui_off_text' => '',
                ])
                ->addRepeater('menu_child', [
                    'label' => 'Submenu',
                    'layout' => 'table',
                    'button_label' => 'Add Subitem',
                    'rows_per_page' => 20,
                    'conditional_logic' => [
                    [
                        [
                            'field' => 'is_submenu',
                            'operator' => '==',
                            'value' => 1,
                        ],
                    ],
                ],
                    'wrapper' => [
                        'width' => '100%',
                        'class' => '',
                        'id' => '',
                    ],
                ])
                    ->addText('title', [
                        'label' => 'Title',
                        'required' => 0,
                        'wrapper' => [
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ],
                    ])
                    ->addText('anchor_link', [
                        'label' => 'Anchor link',
                        'required' => 0,
                        'wrapper' => [
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ],
                        'prepend' => '#',
                    ])
                ->endRepeater()
            ->endRepeater()
            ->addWysiwyg('sidebar_menu_wysiwyg', [
                'label' => 'HTML Content',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'sidebar_menu',
                            'operator' => '==',
                            'value' => 'wysiwyg',
                        ],
                    ],
                ],
                'wrapper' => [
                    'width' => '75%',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ]);

        return $sidebarMenu->build();
    }
}
