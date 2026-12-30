<?php

namespace App\Options;

use App\Fields\Partials\ContainerButtons;
use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Options as Field;

class Options extends Field
{
    /**
     * The option page menu name.
     *
     * @var string
     */
    public $name = 'Theme Settings';

    /**
     * The option page menu slug.
     *
     * @var string
     */
    public $slug = 'theme-settings';

    /**
     * The option page document title.
     *
     * @var string
     */
    public $title = 'Theme Settings: General Options for the Theme';

    /**
     * The option page permission capability.
     *
     * @var string
     */
    public $capability = 'edit_theme_options';

    /**
     * The option page menu position.
     *
     * @var int
     */
    public $position = '99';

    /**
     * The option page visibility in the admin menu.
     *
     * @var boolean
     */
    public $menu = true;

    /**
     * The slug of another admin page to be used as a parent.
     *
     * @var string
     */
    public $parent = null;

    /**
     * The option page menu icon.
     *
     * @var string
     */
    public $icon = null;

    /**
     * Redirect to the first child page if one exists.
     *
     * @var boolean
     */
    public $redirect = true;

    /**
     * The post ID to save and load values from.
     *
     * @var string|int
     */
    public $post = 'options';

    /**
     * The option page autoload setting.
     *
     * @var bool
     */
    public $autoload = true;

    /**
     * The additional option page settings.
     *
     * @var array
     */
    public $settings = [];

    /**
     * Localized text displayed on the submit button.
     */
    public function updateButton(): string
    {
        return __('Update', 'acf');
    }

    /**
     * Localized text displayed after form submission.
     */
    public function updatedMessage(): string
    {
        return __('Options Updated', 'acf');
    }

    /**
     * The option page field group.
     * https://github.com/Log1x/acf-builder-cheatsheet
     */
    public function fields(): array
    {
        $options = Builder::make('options');

        //$options->addPartial(ContainerButtons::class);

        $options
            ->addButtonGroup('header_layout_container', [
                'label' => 'Header Container',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    'container' => 'Simple',
                    'fluid-container' => 'Fluid'
                ],
                'allow_null' => 0,
                'default_value' => 'container',
                'layout' => 'horizontal',
                'return_format' => 'value',
            ]);

        $options
            ->addPartial(ContainerButtons::class);

        $options
            ->addButtonGroup('footer_layout_container', [
                'label' => 'Footer Container',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    'container' => 'Simple',
                    'fluid-container' => 'Fluid'
                ],
                'allow_null' => 0,
                'default_value' => 'container',
                'layout' => 'horizontal',
                'return_format' => 'value',
            ])
            ->addColorPicker('menu_bg_color', [
                'label' => 'Big Menu Background Colour',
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
            ])
            ->addTrueFalse('show_preloader', [
                'label' => 'Show Preloader',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '25%',
                    'class' => '',
                    'id' => '',
                ],
                'message' => '',
                'default_value' => 0,
                'ui' => 1,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])
            ->addNumber('preloader_duration', [
                'label' => 'Preloader Duration',
                'instructions' => 'Enter the duration (in milliseconds) for how long the preloader will be visible the first time an user visits the page.',
                'required' => 0,
                'conditional_logic' => [
                    [
                        [
                            'field' => 'show_preloader',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                ],
                'wrapper' => [
                    'width' => '75%',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '3000',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'min' => '',
                'max' => '',
                'step' => '',
          ]);

        return $options->build();
    }
}
