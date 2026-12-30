<!-- /codigo/resources/views/partials/project-tags.blade.php -->
<a class="
  lg:w-[180px] sm:w-[calc(25%-0.75rem)] w-[calc(50%-0.325rem)]
  reset
  bg-lightgray hover:brightness-90 transition-all
  p-2 mb-2
  no-underline rounded-md focus:outline-none
  text-center text-sm leading-[.8rem] font-bold
  flex lg:hidden items-center justify-center cursor-pointer
">
  All
</a>

<div
  class="
    button-group project-tags
    lg:inline-grid grid
    gap-y-2 gap-x-4
    sm:w-auto w-full
    sm:grid-cols-4 lg:grid-cols-5 grid-cols-2
  "
  data-filter-group="project_tag"
  >
  @foreach($tags as $tag)
    <a class="
      button
      lg:w-[180px] w-full
      transition-colors
      p-2
      no-underline rounded-md
      focus:outline-none
      text-center
      text-sm leading-[.8rem]
      font-bold
      cursor-pointer
      hover:shadow-border
    "
    :class="{ 'underline': filteredTag === '{{ $tag->slug }}' }"
    data-filter=".{{ $tag->slug }}"
    style="background-color: {{ get_field('color', $tag) }}"
    >
      {{ $tag->name }}
    </a>
  @endforeach

  <a class="reset
    bg-lightgray hover:brightness-90 transition-all
    p-2
    no-underline rounded-md focus:outline-none
    text-center text-sm leading-[.8rem] font-bold
    hidden lg:flex lg:w-[180px]
    items-center justify-center cursor-pointer
  ">
    All
  </a>
</div>
<!-- End /codigo/resources/views/partials/project-tags.blade.php -->
