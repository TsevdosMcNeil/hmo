{{--
    @name Content Single Post
    @desc The content layout for guide posts
--}}

<!-- /codigo/resources/views/partials/content-single-post.blade.php -->
<?php

if(get_field('member')) {
  $member_id = get_field('member');
}
else {
  $author_id = get_post_field ('post_author');
  //Get the custom post member where ACF member_user matches the post author ID
  $args = [
    'post_type' => 'member', // Custom post type
    'posts_per_page' => -1, // Get all matching posts
    'meta_query' => [
        [
            'key' => 'member_user', // ACF field name
            'value' => $author_id,
            'compare' => '=', // Exact match
        ],
    ],
  ];
  $member_query = new WP_Query($args);

  //error_log('member_query: ' . print_r($member_query, true));

  if ($member_query->have_posts()) :
      while ($member_query->have_posts()) :
        $member_query->the_post();
        $member_id      = get_the_id();
        $member_excerpt = apply_filters('the_content', get_the_excerpt() );

        //error_log('member_id: ' . print_r($member_id, true));
      endwhile;
      wp_reset_postdata(); // Reset the global post object
  endif;

}



$blogtitle        = get_the_title( get_option( 'page_for_posts' ) );
$blogurl          = get_permalink( get_option( 'page_for_posts' ) );
$publication_date = get_the_date();
$categories       = get_the_category();


$is_sidebar_menu = get_field('sidebar_menu');
if (!$is_sidebar_menu || $is_sidebar_menu == 'none') $is_sidebar_menu = false;

?>

<div class="p-tags
    single-filters
    container
    pt-[160px] md:pt-[180px] lg:pt-[200px] 3xl:pt-[50px]
    pb-10 md:pb-15 lg:pb-20
">
  <div class="p-tags__list
      flex flex-wrap sm:flex-nowrap
      gap-3 md:gap-5 3xl:hidden
  ">
    <form action="{{$blogurl}}"
      method="post"
      class="hidden"
    >
      <input type="hidden"
        name="class"
        value=""
        id="classFilter"
      >
    </form>
    @include('partials.classes')
  </div>
</div>

<div class="p-content
    relative
">
  <article class="p-article
      h-entry
      container
      relative

  ">
      <div class="hidden lg:block">
          {{-- @include('components.single-post-sidebar') --}}
          @include('partials.sidebar-single-post-left')
      </div>

      @hasfield('layout_hide_title')
      @else
        @php($h1margin = '!mb-5 md:!mb-8' )
        @hasfield('reading_time')
          @php($h1margin = '!mb-2 md:!mb-4' )
        @endfield
        <h3 class="header-article__guidetitle
        text-orange
        font-bold
        text-base
        !mb-2
      ">{!! $blogtitle !!}</h3>
      <h1 class="p-article__title
        max-w-[785px]
        {{ $h1margin }}
      ">{!! $title !!}</h1>
      @endfield

      @hasfield('reading_time')
      <p class="p-article__treadingtime
        text-orange
        font-bold
        !mb-2 md:!mb-4
      ">@field('reading_time') read time</p>
      @endfield

      <div class="p-article__content">
          @if (has_post_thumbnail())
              <div class="mb-8">
                  <img src="{{ get_the_post_thumbnail_url() }}" alt="{!! $title !!}"
                      class="w-full h-auto rounded">
              </div>
          @endif

          <div class="lg:hidden">
              @include('components.single-post-mobile-topbar')
          </div>

          @if($is_sidebar_menu)
            <div class="mx-auto" >
              {!! get_split_content_part(get_the_content(), 'before_h2') !!}
            </div>
            <div class="mx-auto jump_menu_content" >
              <p class="block font-bold mb-1 mt-5">Jump to</p>
              @include('components.jump-menu')
            </div>
            <div class="mx-auto" >
              {!! get_split_content_part(get_the_content(), 'after_h2') !!}
            </div>
          @else
            <div class="mx-auto" >
              @php(the_content())
            </div>
          @endif

          @if(isset($member_excerpt) && $member_excerpt)
          <div class="mx-auto">
            @include('components.author-card')
            <div class="lg:hidden">
              {!! $member_excerpt !!}
            </div>
          </div>
          @endif

      </div>

      @include('partials.sidebar-single-post-right')
  </article>



    @include('components.related-posts')


</div>
<div style="height:5rem"
    aria-hidden="true"
    class="wp-block-spacer
      is-style-mobile-show"
  ></div>
<!-- End /codigo/resources/views/partials/content-single-post.blade.php -->
