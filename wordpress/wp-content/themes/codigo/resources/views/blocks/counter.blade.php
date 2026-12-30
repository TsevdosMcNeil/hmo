<div id="{{ $counter->id  }}"
  class="wp-custom-block-number-counter
    wp-block-columns
    is-layout-flex
  {{ $block->classes }}"
  style="{{ $block->inlineStyle }}"
>
  <div class="wp-block-column">
    <h2 class="wp-block-heading number-counter--number">
      <span data-target="{{ $counter->end_number }}"
        data-speed="{{ $counter->speed }}"
        data-increment="{{ $counter->increment }}"
        class="counter">{{ $counter->start_number }}</span><span class="symbol">{{ $counter->symbol  }}</span>
    </h2>
    <p class="number-counter--label">{{  $counter->label  }}</p>
  </div>
</div>
