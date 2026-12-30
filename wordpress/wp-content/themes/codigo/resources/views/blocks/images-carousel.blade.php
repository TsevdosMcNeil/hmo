{{--
    @name Images Carousel
    @desc It displaysa images carousel
--}}
<!-- codigo/resources/views/blocks/images-carousel.blade.php -->
<div id="{{ $carousel->id  }}"
  class="wrapper-carousel
    relative
    mbtb-only:overflow-x-hidden
    {{ $block->classes }}"
  style="{{ $block->inlineStyle }}"
>
  @if( $carousel->arrows )
       <!-- Prev arrow button -->
       <button class="tns-arrow
          prev-button
          wp-block-button
          button-arrow-right
          cursor-pointer
          absolute
          top-1/2
          -translate-y-1/2
          -left-3
          z-10
          mbtb-only:hidden
          transition-all
        ">
          <span class="wp-block-button__link
            wp-element-button
            rounded-full"
          >→</span>
        </button>
  @endif
  @if( $carousel->slides
      && count( $carousel->slides )
  )
    <div
      class="tiny-carousel"
      @if( $carousel->items )
          data-items="{{ $carousel->items }}"
      @endif
      @if( $carousel->autoplay )
          data-autoplay="1"
      @endif
      @if($carousel->navigation )
          data-navigation="1"
      @endif
      @if( $carousel->transition )
          data-transition="{{ $carousel->transition }}"
      @endif
    >
      @foreach ($carousel->slides as $slide)
      <div>
        <figure class="p-3">
          {!! wp_get_attachment_image(
              $slide['image'] ,
              'full',
              false,
              ['class' => 'rounded aspect-[3/2] w-full']
          ) !!}
          <figcaption class="mt-2">{{ $slide['caption'] }}</figcaption>
        </figure>
      </div>
      @endforeach
    </div>
    @if( $carousel->arrows )
        <!-- Next arrow button -->
        <button class="tns-arrow
          next-button
          wp-block-button
          button-arrow-right
          cursor-pointer
          absolute
          top-1/2
          -translate-y-1/2
          right-3
          z-10
          mbtb-only:hidden
          transition-all
        ">
          <span class="wp-block-button__link
            wp-element-button
            rounded-full"
          >→</span>
        </button>
    @endif

    @if( $carousel->arrows || $carousel->navigation )
    <style>
      #{{ $carousel->id }} .tns-nav button {
        background-color: {{ $carousel->nav_color }};
      }
      #{{ $carousel->id }} .tns-nav button.tns-nav-active {
        background-color: {{ $carousel->nav_active_color }};
      }


      #{{ $carousel->id }} .tns-arrow span {
        background-color: {{ $carousel->nav_active_color }};
      }
      #{{ $carousel->id }} .tns-arrow span:hover {
        background-color: {{ $carousel->nav_color }};
      }


    </style>
    @endif
  @else
    <p>{{ $block->preview ? 'Add images...' : 'No images found!' }}</p>
  @endif
</div>
<!-- End codigo/resources/views/blocks/images-carousel.blade.php -->
