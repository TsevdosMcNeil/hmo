<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class HoldingPage extends Field
{
	/**
	 * The field group.
	 * see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file#image
	 * see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file#color-picker
	 * see https://log1x.github.io/sage-directives-docs/usage/acf.html
	 */
	public function fields(): array
	{
		$pageHolding = get_page_by_path('holding-page');

		if (!$pageHolding)  return [];

		$holdingPage = Builder::make(
			'holding_page'
		);

		$holdingPage
			->setLocation('page', '==', $pageHolding->ID);


		$bg_colours = [
			'bw'     => 'B&W',
			'orange' => 'Orange',
			'green'  => 'Green',
		];
		$bg_positions = [
			'top_left'     => 'Top Left',
			'top_right'    => 'Top Right',
			'bottom_left'  => 'Bottom Left',
			'bottom_right' => 'Bottom Right',
		];

		foreach ($bg_colours as $colour_key => $colour_label) {
			$holdingPage
				->addColorPicker('bg_' . $colour_key, [
					'label' => $colour_label . ' Background Colour',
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

			foreach ($bg_positions as $position_key => $positon_label) {
				$holdingPage
					->addImage('bg_' . $colour_key . '_' . $position_key, [
						'label' => $colour_label . ' Background ' . $positon_label,
						'instructions' => '',
						'required' => 0,
						'conditional_logic' => [],
						'wrapper' => [
							'width' => '25%',
							'class' => '',
							'id' => '',
						],
						'return_format' => 'array',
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
			}
		}

		return $holdingPage->build();
	}
}
