{{--
    @name Sidebar Partners Filters
    @desc The sidebar for partners posts index
--}}

<!-- /codigo/resources/views/partials/sidebar-partners.blade.php -->
@php($sidebar_image = get_field('sidebar_image', get_option('page_for_posts')))

<div id="sidebarFilters"
  class="hidden lg:block
    lg:w-[200px] md:w-[180px]
    fixed z-1
    left-6"
>

  @if( $sidebar_image )
    <div class="sidebar-image
      relative
      mb-3
    ">
      {!! wp_get_attachment_image( $sidebar_image, 'full' ) !!}
    </div>
  @endif

  <div class="relative overflow-y-auto">
    <a class="
        w-full
        bg-lightgray hover:brightness-90 transition-all
        p-2 mb-2
        no-underline rounded-md focus:outline-none
        text-center text-sm leading-[.8rem] font-bold
        flex items-center justify-center cursor-pointer
      "
       @click="toggleTagsAccordion()">
      Expertise
    </a>
    <div class="tags-accordion">
      @php($categories = get_terms([
        'taxonomy' => 'expertise',
        'hide_empty' => false,
        'orderby' => 'ID',
        'order' => 'ASC'
      ]))

      @foreach ($categories as $category)
        <a class="
            bg-beige hover:bg-lightgray transition-colors
            p-2 flex items-center justify-center mb-2
            no-underline rounded-md
            focus:outline-none
            text-center
            text-sm leading-[.8rem]
            font-bold
            cursor-pointer
          "
           data-tag="{{ $category->slug }}"
           :class="{ 'bg-lightgray': filteredCategory === '{{ $category->slug }}' }" @click="filterCategory('{{ $category->slug }}')"
        >
          {!! $category->name !!}
        </a>
      @endforeach
    </div>

    <a class="
        w-full
        bg-lightgray hover:brightness-90 transition-all
        p-2
        no-underline rounded-md focus:outline-none
        text-center text-sm leading-[.8rem] font-bold
        flex items-center justify-center cursor-pointer
      "
       @click="resetFilters()">
      All
    </a>
    <div class="bottom-arrow" style="display: none;">
      <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 121.63 62.48" style="enable-background:new 0 0 121.63 62.48;" xml:space="preserve"> <g> <polyline fill="none" stroke="#11191F" stroke-width="2.6184" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" points="119.88,1.71 60.82,60.77 1.75,1.71 	"></polyline> </g> </svg>
    </div>
  </div>
</div>
<!-- /codigo/resources/views/partials/sidebar-partners.blade.php -->
