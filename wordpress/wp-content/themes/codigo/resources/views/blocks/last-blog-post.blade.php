{{--
    @name Post Card
    @desc It displays the post  in a card with them ain features: thumbnail, excerpt, taxonomies, etc....
--}}
<!-- codigo/resources/views/blocks/last-blog-post.blade.php -->
<div class="is-style-with-arrow
    {{ $block->classes }}
   "
  style="{{ $block->inlineStyle }}"
>
  @if ($selectedPost)
    <div class="grid grid-cols-6 gap-3">
      <div class="wp-block-last-post__featured-image
        col-span-6
        lg:col-span-3 lg:col-start-4"
      >
        <figure class="wp-block-image
          size-large
          mt-3 mb-3
          lg:-mt-[57px] lg:mb-0"
        >
          {!! $selectedPost->thumbnail !!}
        </figure>
      </div>

      @if ($selectedPost->categories)
        <ul class="mt-auto flex gap-2 flex-wrap col-span-6">
            @foreach ($selectedPost->categories as $category)
                @php($catcolor = $selectedPost->forced_cat_color ?? getCategoryColour($category))

                <li class="inline-block">
                    <span
                        class="inline-block
                          font-bold
                          bg-green
                          px-2 py-1
                          text-sm
                          no-underline
                          rounded
                          focus:outline-none
                        "
                        style="background-color: {{ $catcolor }};">
                        {{ $category->name }}
                    </span>
                </li>
            @endforeach
        </ul>
      @endif
      <h2 class="col-span-6 lg:col-span-5">
        <a href="{{ $block->preview ? '#' : $selectedPost->permalink }}"
          class="no-underline">
          {{ $selectedPost->post_title }}
          <div class="wp-block-buttons inline-block">
            {{ $selectedPost->lastword }}
            <span class="wp-block-button
              button-arrow-right"
            >
              <span class=" wp-block-button__link
                  has-background
                  wp-element-button
                  rounded-full
                  {{-- translate-y-[30%] md:translate-y-[20%] lg:translate-y-[30%] --}}
                  {{ $selectedPost->arrow_background_colour ? '' : 'has-white-background-color' }}"
                style="{{ $selectedPost->arrow_background_colour ? 'background-color:'.$selectedPost->arrow_background_colour : '' }}">→</span>
            </span>
          </div>
        </a>
      </h2>
    </div>
  @else
      <p>{{ $block->preview ? 'Add an post...' : 'No posts found!' }}</p>
  @endif
</div>
<!-- End codigo/resources/views/blocks/last-blog-post.blade.php -->
