{{--
    @name Sidebar Filters
    @desc The sidebar for guide posts index
--}}

<!-- /codigo/resources/views/partials/sidebar-filters.blade.php -->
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
      Popular Topics
    </a>
    <div class="tags-accordion">
      @php($tags = get_tags([
        'hide_empty' => false,
        'orderby' => 'ID',
        'order' => 'ASC']))

      @foreach ($tags as $tag)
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
           data-tag="{{ $tag->slug }}"
           :class="{ 'bg-lightgray': filteredTag === '{{ $tag->slug }}' }" @click="filterTag('{{ $tag->slug }}')"

        >
          {{ $tag->name }}
        </a>
      @endforeach
    </div>

    <a class="
        w-full
        bg-lightgray hover:brightness-90 transition-all
        p-2 mb-2
        no-underline rounded-md focus:outline-none
        text-center text-sm leading-[.8rem] font-bold
        flex items-center justify-center cursor-pointer
      "
       @click="toggleCategoriesAccordion()">
      Categories
    </a>
    <div class="categories-accordion" style="display: none;">
      @php($categories = get_terms([
        'taxonomy' => 'category',
        'orderby'  => 'ID',
        'order'    => 'ASC',
        'parent'   => 0,
      ]))

      @foreach ($categories as $category)
        @php($catcolor = getCategoryColour($category))

        @php( $subcategories = get_terms([
          'taxonomy' => 'category',
          'orderby'  => 'ID',
          'order'    => 'ASC',
          'parent'   => $category->term_id,
        ]))

        @php($subcategoriesCount = count($subcategories))

        <a class="
            hover:brightness-90
            transition-all
            p-2 mb-2
            no-underline rounded-md
            focus:outline-none
            text-center
            text-sm leading-[.8rem]
            font-bold
            flex items-center justify-center
            cursor-pointer
          "
           style="background-color: {{ $catcolor }};" @click="toggleCategoryAccordion('{{ $category->slug }}', {{ $subcategoriesCount }})">
          {{ $category->name }}
        </a>

        @if ($subcategoriesCount > 0)
          <ul
            class="rounded-md my-2 category-accordion-{{ $category->slug }}"
            style="background-color: {{ $catcolor }}30;display: none;"
          >
            @if ($subcategoriesCount > 1)
              <li>
                <a class="
                    block
                    transition-all
                    hover:opacity-50
                    px-2 py-1.5
                    no-underline rounded
                    focus:outline-none
                    text-sm leading-[.8rem]
                    cursor-pointer
                  "
                   @click="filterCategory('{{ $category->slug }}')">
                  All
                </a>
              </li>
            @endif

            @foreach ($subcategories as $subcategory)
              <li>
                <a class="
                    block
                    transition-all
                    hover:opacity-50
                    px-2 py-1.5
                    no-underline rounded
                    focus:outline-none
                    text-sm leading-[.8rem]
                    cursor-pointer
                  "
                  @click="filterCategory('{{ $subcategory->slug }}')">
                  {{ $subcategory->name }}
                </a>
              </li>
            @endforeach
          </ul>
        @endif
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
<!-- /codigo/resources/views/partials/sidebar-filters.blade.php -->
