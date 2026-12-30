<div class="{{ $block->classes }}" style="{{ $block->inlineStyle }}">
  <div
    class="calculator-form-app"
    data-type="{{ $calculatorForm['type'] }}"
    data-style="{{ $calculatorForm['type'] === 'deal-analyzer' ? 'simple-calc' : $calculatorForm['style'] }}"
    data-title="{{ $calculatorForm['name'] }}"
    data-description="{{ $calculatorForm['description'] }}"
    data-default-image="{{ $calculatorForm['default_image'] }}"
    data-result-image="{{ $calculatorForm['result_image'] }}"
    data-background="{{ $calculatorForm['background_color'] }}"
    data-show-arrow="{{ $calculatorForm['show_arrow'] }}"
    data-arrow-text="{{ $calculatorForm['arrow_text'] }}"
  >
    <div class="bg-white px-4 py-3">
      {{ $calculatorForm['name'] }}
    </div>
  </div>
</div>
