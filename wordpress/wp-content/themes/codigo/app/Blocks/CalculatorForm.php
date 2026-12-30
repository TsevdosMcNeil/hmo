<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class CalculatorForm extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Calculator Form';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'A simple Calculator Form block.';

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
    public $icon = 'calculator';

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
        'align' => false,
        'styles' => false,
        'align_text' => false,
        'align_content' => false,
        'full_height' => false,
        'anchor' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => false,
        'dimensions' => false,
        'color' => false,
    ];

    /**
     * The block styles.
     *
     * @var array
     */
    public $styles = [];

    /**
     * The block preview example data.
     *
     * @var array
     */
    public $example = [];

    /**
     * The block template.
     *
     * @var array
     */
    public $template = [];

    /**
     * Choices for the calculator form type field.
     *
     * @var array
     */
    public array $formTypes = [
        'mortgage-calculator' => 'Mortgage Calculator',
        'vat-calculator' => 'VAT Calculator',
        'stamp-duty-calculator' => 'Stamp Duty Calculator',
        'deal-analyzer' => 'Deal Analyser',
    ];


    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        $type = get_field('calculator_form_type');

        return [
            'calculatorForm' => [
                'type' => $type,
                'name' => get_field('title') ?: $this->formTypes[$type],
                'style' => get_field('style') ?: 'simple_calc',
                'description' => get_field('description'),
                'default_image' => get_field('default_image'),
                'result_image' => get_field('result_image'),
                'background_color' => get_field('background_color'),
                'show_arrow' => get_field('show_arrow') ?: false,
                'arrow_text' => get_field('arrow_text'),
            ],
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $calculatorForm = Builder::make('calculator_form');

        $detailedCalcCondition = [
            [
                [
                    'field' => 'style',
                    'operator' => '==',
                    'value' => 'detailed_calc',
                ],
            ],
        ];

        $calculatorForm
            ->addSelect('calculator_form_type', [
                'label' => 'Calculator Form Type',
                'choices' => $this->formTypes,
                'default_value' => 'mortgage-calculator',
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'return_format' => 'value',
            ])
            ->addText('title', [
                'label' => 'Title',
                'instructions' => '',
                'required' => 0,
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ])
            ->addSelect('style', [
                'label' => 'Style',
                'choices' => [
                    'simple_calc' => 'Simple Calculator',
                    'detailed_calc' => 'Calculator with Details',
                ],
                'default_value' => 'simple_calc',
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'return_format' => 'value',
            ])
            ->addTextarea('description', [
                'label' => 'Description',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => $detailedCalcCondition,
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
            ->addImage('default_image', [
                'label' => 'Default Image',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => $detailedCalcCondition,
                'wrapper' => [
                    'width' => '100%',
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
            ])
            ->addImage('result_image', [
                'label' => 'Result Image',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => $detailedCalcCondition,
                'wrapper' => [
                    'width' => '100%',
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
            ])
            ->addColorPicker('background_color', [
                'label' => 'Background Color',
                'conditional_logic' => [
                    [
                        [
                            'field' => 'calculator_form_type',
                            'operator' => '==',
                            'value' => 'deal-analyzer',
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
            ->addTrueFalse('show_arrow', [
                'label' => 'Show Arrow',
                'conditional_logic' => [
                    [
                        [
                            'field' => 'calculator_form_type',
                            'operator' => '==',
                            'value' => 'deal-analyzer',
                        ],
                    ],
                ],
                'message' => '',
                'default_value' => 0,
                'ui' => true,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])
            ->addText('arrow_text', [
                'label' => 'Arrow Text',
                'conditional_logic' => [
                    [
                        [
                            'field' => 'calculator_form_type',
                            'operator' => '==',
                            'value' => 'deal-analyzer',
                        ],
                        [
                            'field' => 'show_arrow',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                ],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => 'Fill the above form for the next step',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ]);

        return $calculatorForm->build();
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
