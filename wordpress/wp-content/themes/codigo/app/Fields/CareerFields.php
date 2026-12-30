<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class CareerFields extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $careerFields = Builder::make('career_fields', [
            'position' => 'side'
        ]);

        $careerFields
            ->setLocation('post_type', '==', 'career');

        $careerFields
            ->addText('back_link_text', [
                'label' => 'Go back text',
                'default_value' => 'Back to careers',
            ])
            ->addText('back_link_url', [
                'label' => 'Go back URL',
                'default_value' => '',
            ]);

        return $careerFields->build();
    }
}
