<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class LayoutOptions extends Field
{
    /**
     * The field group.
     * https://github.com/Log1x/acf-builder-cheatsheet
     */
    public function fields(): array
    {
        $layoutOptions = Builder::make(
            'layout_options',
            ['position' => 'side']
        );

        $layoutOptions
            ->setLocation('post_type', '==', 'page')
            ->or('post_type', '==', 'post')
            ->or('post_type', '==', 'project')
            ->or('post_type', '==', 'career')
            ->or('post_type', '==', 'member');


        $layoutOptions
            ->addTrueFalse('layout_hide_title', [
                'label' => 'Hide Title',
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

        $layoutOptions
            ->addColorPicker('layout_background', [
                'label' => 'Background Colour',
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

            $layoutOptions
            ->addColorPicker('layout_hmobile_background', [
                'label' => 'Mobile Header Background Colour',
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

            $layoutOptions
            ->addButtonGroup('navigation_style', [
                'label' => 'Navigation Style',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    'navigation-light' => 'Light',
                    'navigation-dark' => 'Dark'
                ],
                'allow_null' => 0,
                'default_value' => 'navigation-dark',
                'layout' => 'horizontal',
                'return_format' => 'value',
            ]);

        $layoutOptions
            ->addColorPicker('layout_quote_background', [
                'label' => 'Quote button background colour',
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

        $layoutOptions
            ->addColorPicker('layout_quote_background_hover', [
                'label' => 'Quote button background hover colour',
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

        $layoutOptions
            ->addColorPicker('layout_portfolio_background', [
                'label' => 'Portfolio button background colour',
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

        $layoutOptions
            ->addColorPicker('layout_portfolio_background_hover', [
                'label' => 'Portfolio button background hover colour',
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

        $layoutOptions
            ->addImage('layout_custom_logo', [
                'label' => 'Custom Logo',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
                'library' => 'all',
                'min_width' => '',
                'min_height' => '',
                'min_size' => '',
                'max_width' => '',
                'max_height' => '',
                'max_size' => '',
                'mime_types' => '',
            ]);

        // Custom Menu
        $menus = wp_get_nav_menus();
        $menuChoices = [];
        foreach ($menus as $menu) {
            $menuChoices[$menu->term_id] = $menu->name;
        }

        $layoutOptions
            ->addSelect('layout_custom_menu', [
                'label' => 'Custom Menu',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => $menuChoices,
                'default_value' => [],
                'allow_null' => 1,
                'multiple' => 0,
                'ui' => 0,
                'ajax' => 0,
                'return_format' => 'value',
                'placeholder' => '',
            ]);

        return $layoutOptions->build();
    }
}
