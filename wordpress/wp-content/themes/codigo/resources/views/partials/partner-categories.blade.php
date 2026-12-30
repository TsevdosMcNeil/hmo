{{--
    @name Partner Categories
    @desc The categories CTAs
--}}
<!-- /resources/views/partials/partner-categories.blade.php -->
<div id="filterExpertise" class="3xl:hidden">
  <div
    class="
      p-categories
      sm:inline-grid grid
      md:gap-4 gap-3
      mt-5
      w-auto
      grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5
      xl:mr-5 mr-0
    ">
    @php($categories = get_terms([
      'taxonomy' => 'expertise',
      'orderby'  => 'ID',
      'order'    => 'ASC',
      'parent'   => 0,
      'hide_empty' => false,
    ]))

    @foreach ($categories as $category)
      <div class="lg:w-[210px] w-full">
        <a class="
            hover:brightness-90
            transition-all
            p-2 px-4 bg-lightgray
            no-underline rounded-md
            focus:outline-none
            text-center
            text-sm leading-[.8rem]
            font-bold
            flex items-center justify-center
            cursor-pointer relative
          "
          @click="filterCategory('{{ $category->slug }}')"
          data-category="{{ $category->slug }}"
        >
          {!! $category->name !!}

          <span
            v-if="filteredCategory == '{{ $category->slug }}'"
            class="remove-filter absolute right-1"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z"/></svg>
          </span>
        </a>
      </div>
    @endforeach
    <div class="w-full lg:w-[210px]">
      <a class="reset-filters
          block w-full
          bg-lightgray hover:brightness-90 transition-all
          p-2  no-underline rounded-md focus:outline-none
          text-center text-sm leading-[.8rem] font-bold cursor-pointer
        "
        @click="resetFilters()"
      >
        All
      </a>
    </div>
  </div>
</div>
<!-- End /resources/views/partials/partner-categories.blade.php -->
