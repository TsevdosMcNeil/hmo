<div class="container flex gap-4 mt-10">
    @php($prev_post = get_previous_post())
    @php($next_post = get_next_post())

    @if ($prev_post)
        <a href="{{ get_permalink($prev_post->ID) }}"
            class="
              prev-article no-underline
              lg:absolute bottom-0 left-0
              block
              bg-beige
              overflow-hidden
              rounded lg:rounded-l-none
              w-[50%] lg:w-[165px]
              hover:transform lg:hover:scale-125 transition-all origin-bottom-left
            ">
            <img src="{{ get_the_post_thumbnail_url($prev_post->ID) }}" alt="{{ $prev_post->post_title }}"
                class="w-full h-[130px] object-cover">

            <div class="prev-article__content px-2 pt-3 pb-4">
                <span class="font-bold block mb-1">Previous</span>
                <span class="block content">{{ $prev_post->post_title }}</span>
            </div>
        </a>
    @endif

    @if ($next_post)
        <a href="{{ get_permalink($next_post->ID) }}"
            class="
              next-article no-underline
              lg:absolute bottom-0 right-0
              block
              bg-beige
              overflow-hidden
              rounded lg:rounded-r-none
              w-[50%] lg:w-[165px]
              hover:transform lg:hover:scale-125 transition-all origin-bottom-right
            ">
            <img src="{{ get_the_post_thumbnail_url($next_post->ID) }}" alt="{{ $next_post->post_title }}"
                class="w-full h-[130px] object-cover">

            <div class="prev-article__content px-2 pt-3 pb-4">
                <span class="font-bold block mb-1">Next</span>
                <span class="block content">{{ $next_post->post_title }}</span>
            </div>
        </a>
    @endif
</div>
