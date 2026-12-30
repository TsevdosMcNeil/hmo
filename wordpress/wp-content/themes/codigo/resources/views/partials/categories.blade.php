{{--
    @name Categories
    @desc The categories CTAs
--}}
<!-- /resources/views/partials/categories.blade.php -->
<div id="filterCategories">
  <div
    class="
    p-categories
    sm:inline-grid grid
    md:gap-5 gap-3
    md:mt-5 mt-3
    w-auto
    grid-cols-2 sm:grid-cols-5
    xl:mr-5 mr-0
    ">
    @php( $categories = get_terms([
        'taxonomy' => 'category',
        'orderby'  => 'ID',
        'order'    => 'ASC',
        'parent'   => 0,
    ]))

    @foreach ($categories as $category)
      @php($catcolor = getCategoryColour($category))

      <div class="lg:w-[180px] w-full">
        <a class="
              hover:brightness-90
              transition-all
              p-2
              no-underline rounded-md
              focus:outline-none
              text-center
              text-sm leading-[.8rem]
              font-bold
              flex items-center justify-center
              cursor-pointer relative
            "
           style="background-color: {{ $catcolor }};" @click="filterCategory('{{ $category->slug }}')"
           data-category="{{ $category->slug }}"
        >
          {{ $category->name }}

          <span
            v-if="filteredCategory == '{{ $category->slug }}'"
            class="remove-filter"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z"/></svg>
          </span>
        </a>

        @php( $subcategories = get_terms([
            'taxonomy' => 'category',
            'orderby'  => 'ID',
            'order'    => 'ASC',
            'parent'   => $category->term_id,
        ]))

        <ul class="rounded-md mt-2" style="background-color: {{ $catcolor }}30;">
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
                 @click="filterCategory('{{ $subcategory->slug }}', '{{ $subcategory->name }}', '{{ $category->slug }}')"
                 data-category="{{ $subcategory->slug }}"
                 data-parent="{{ $category->slug }}"
              >
                {{ $subcategory->name }}
              </a>
            </li>
          @endforeach
        </ul>

        <label
          v-if="subcategoryName && parentCategory == '{{ $category->slug }}'"
          class="
            block relative bg-lightgray
            py-1.5 pl-2 pr-4 taxonomy-label
            rounded-md mt-2
            text-sm leading-[.8rem]
          "
        >
          @{{ subcategoryName }}
          <span class="remove-filter" @click="resetFilters()">
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z"/></svg>
          </span>
        </label>
      </div>
    @endforeach
    <div class="w-full lg:w-[180px]">
    <a class="reset-filters
        block w-full
        bg-lightgray hover:brightness-90 transition-all
        p-2  no-underline rounded-md focus:outline-none
        text-center text-sm leading-[.8rem] font-bold cursor-pointer
      "
      @click="resetFilters()">
        All
      </a>
    </div>
  </div>


</div>
<!-- End /resources/views/partials/categories.blade.php -->
