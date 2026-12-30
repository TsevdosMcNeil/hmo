{{--
    @name Categories
    @desc The component for displaying categories
--}}

<!-- /codigo/resources/views/components/categories.blade.php -->

@if ($categories)
  <div class="p-sidebar__categories
        mb-5
        flex flex-wrap
        gap-3
      ">
    @foreach ($categories as $category)
      {{-- @php($color = get_field('primary_color', $category))
      @if (!$color || $category->parent)
          @php($color = get_field('primary_color', get_category($category->parent)))
      @endif

      @if (!$color)
          @php($color = '#00AF3F')
      @endif --}}

      @php($color = '#FFB71B')

      <span class="p-sidebar__category p-1.5 bg-lightpink rounded text-bold" style="background-color: {{ $color }};">
        <a class="!no-underline !text-black"
          href="{{ get_category_link($category->term_id) }}"
        >{{ $category->name }}</a>
      </span>
    @endforeach
  </div>
@endif
<!-- End /codigo/resources/views/components/categories.blade.php -->
