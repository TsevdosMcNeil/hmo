<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ExtraFields extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $extraFields = Builder::make(
            'extra_fields',
            ['position' => 'side']
        );

        $extraFields
            ->setLocation('post_type', '==', 'post');

        $extraFields->addText('reading_time', [
            'label' => 'Reading Time',
            'instructions' => 'Please enter the estimated reading time of the article. E.g. 23 min read',
            'required' => 0,
            'conditional_logic' => [],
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
        ])->addPostObject('member', [
            'label' => 'Author',
            'instructions' => 'If necessary, select here an author to display on the frontend who is not the original Wordpress author.',
            'required' => 0,
            'conditional_logic' => [],
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'post_type' => [0 => 'member'],
            'taxonomy' => [],
            'allow_null' => 1,
            'multiple' => 0,
            'return_format' => 'id',
            'ui' => 1,
        ]);

        return $extraFields->build();
    }
}
