<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class PartnerFields extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $partnerFields = Builder::make('partner_fields', ['position' => 'side']);

        $partnerFields
            ->setLocation('post_type', '==', 'partner');

        $partnerFields
            ->addTrueFalse('featured', [
                'label' => 'Featured',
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
                'ui' => 1,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ]);

        return $partnerFields->build();
    }
}
