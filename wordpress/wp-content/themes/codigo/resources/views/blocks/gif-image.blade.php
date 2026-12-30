<div class="{{ $block->classes }}" style="{{ $block->inlineStyle }}">
  @if ($default_image && $hover_image)
      <figure class=" gif-image
          wp-block-image
          w-full
          h-full
        "
        data-timing="{{ $timing }}"
        data-gifsrc = {{ $default_image }}
        data-staticsrc = {{ $hover_image }}
      >
        <img src="{{ $default_image }}"
          alt = ""
          class = "w-full h-auto"

          />
      </figure>
  @else
    <p>{{ 'Add a gif and an image...' }}</p>
  @endif
</div>
