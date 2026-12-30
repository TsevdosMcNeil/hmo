<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class MemberFields extends Field
{
    /**
     * The field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {
        $memberFields = Builder::make('member_fields', [
            'title' => 'Member Fields',
        ]);

        $memberFields
            ->setLocation('post_type', '==', 'member');

        $memberFields->addText('member_position')
            ->setLabel('Position')
            ->setInstructions('The position of the member.')
            ->addUser('member_user', [
                'label' => 'Wordpress User',
                'instructions' => 'Link this member to a Wordpress user (if any).',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'role' => '',
                'allow_null' => 0,
                'multiple' => 0,
            ]);

        return $memberFields->build();
    }
}
