{{--
    @name Content Single Project
    @desc The content layout for posts
--}}

<!-- /codigo/resources/views/partials/content-single.blade.php -->
<article @php(post_class('h-entry'))>
  <div class="pt-[180px] lg:pt-[200px] pb-10 md:pb-15 lg:pb-20 container">
    <div class="relative">
      <a
        href="{{ get_field('back_link_url') }}"
        class="
          font-bold no-underline text-black text-sm
          3xl:absolute 3xl:top-2 3xl:-left-[200px]
          3xl:mb-0 mb-8 block
        "
      >
        ← {{ get_field('back_link_text') }}
      </a>

      @php(the_content())
    </div>
  </div>
  @php(comments_template())
</article>
