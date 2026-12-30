{{--
    @name Filter Classes
    @desc The filter bar for guide post classes
--}}

<!-- /codigo/resources/views/partials/classes.blade.php -->
@php($blogurl = get_permalink( get_option( 'page_for_posts' ) ))


<div id="filterClasses"
  class="
    p-tags
    lg:inline-grid grid
    md:gap-5 gap-3
    md:mt-5 mt-3
    w-full lg:w-auto
    sm:grid-cols-5 grid-cols-2
">
  @php($classes = get_terms(
      array(
        'taxonomy'   => 'class',
        'hide_empty' => false,
        'orderby' => 'ID',
        'order' => 'ASC'
      )
    )
  //$tags = get_tags(['hide_empty' => false, 'orderby' => 'ID', 'order' => 'ASC'])
  )
  @foreach ($classes as $class)
    <a class="class-filter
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
      :class="{ 'shadow-border': filteredClass === '{{ $class->slug }}' }"
      @click="filterClass('{{ $class->slug }}')"
      data-class="{{ $class->slug }}"
      style="background-color: {{ get_field('primary_color', $class) }}"
    >
      {{ $class->name }}
    </a>
  @endforeach
  @if ( !is_home() )
    <a class="lg:w-[180px] w-full
        bg-beige hover:bg-lightgray transition-colors
        p-2
        no-underline rounded-md
        focus:outline-none
        text-center
        text-sm leading-[.8rem]
        font-bold
        cursor-pointer
      "
      href="{{ $blogurl }}"
    > All</a>
  @endif
</div>
<!-- End /codigo/resources/views/partials/classes.blade.php -->
