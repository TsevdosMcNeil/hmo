{{--
    @name Content Card
    @desc The content layout for post cards
--}}

<!-- /codigo/resources/views/partials/card.blade.php -->
<article
    class="flex
        flex-col
        justify-start
        rounded
        lg:col-span-2 md:col-span-3 col-span-6
        {{ $selectedPost->article_class }}
    "
    style="background-color: {{ $selectedPost->bg_color ?? 'white' }};">
    <a href="{{ $block->preview ? '#' : $selectedPost->permalink }}">
        <figure class="wp-block-image size-large ">
            {!! get_the_post_thumbnail($selectedPost->ID, 'large', ['class' => 'rounded-t aspect-[383/215]']) !!}
        </figure>
    </a>

    <div class="
    p-4 flex
    flex-col
    justify-start
    h-full
  ">
        <h5>
            <a href="{{ $block->preview ? '#' : $selectedPost->permalink }}"
                class="no-underline">{{ $selectedPost->post_title }}</a>
        </h5>
        <div class="my-3 line-clamp-3 mb-7 text-sm">{{ $selectedPost->excerpt }}</div>


        @if ($selectedPost->categories)
            <ul class="mt-auto flex gap-2 flex-wrap">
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
    </div>

</article>
<!-- End /codigo/resources/views/partials/card.blade.php -->
