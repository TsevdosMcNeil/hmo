<div id="grid" class="-my-2 overflow-hidden">
  @php($taxonomies = [
    'project_unit',
    'project_category',
    'project_location',
    'project_service',
    'project_resident'
  ])

  <div class="grid-sizer w-full sm:w-1/2 lg:w-1/3 xl:w-1/4"></div>
  @php($show_tag_counter = 0)
  @php($index_tag = 0)
  @foreach($projects as $project)
    @php($terms = get_terms_by_taxonomies(
      $project,
      $taxonomies,
      'name',
      true
    ))
    @php($terms_slugs = get_terms_by_taxonomies(
      $project,
      [...$taxonomies, 'project_tag'],
      'slug'
    ))
    {{-- @php(error_log(print_r($terms_slugs, true))) --}}
    @php($miniature_size = get_field('miniature_size', $project->ID) ?: 'normal')

    <div class="
      grid-item float-left px-2 my-2 overflow-hidden
      {{ $miniature_size === 'large'
        ? 'grid-item--width-2 w-full sm:w-1/2 lg:w-2/3 xl:w-1/2 lg:h-[420px]'
        : 'w-full sm:w-1/2 lg:w-1/3 xl:w-1/4 lg:h-[200px]' }}
      {{ implode(' ', $terms_slugs) }}
    ">
      <a
        href="{{ get_permalink($project->ID) }}"
        class="block group relative rounded-md overflow-hidden no-underline w-full h-full"
      >
        <img
          src="{{ get_the_post_thumbnail_url($project->ID) }}" alt="{{ $project->post_title }}"
          class="w-full h-full object-cover"
        >
        <div class="
          content p-4 group-hover:opacity-100 opacity-0
          absolute top-0 left-0 w-full h-full
          bg-black bg-opacity-60 transition-all duration-300
          text-white
        ">
          <h4 class="text-base font-bold !mb-2">{{ $project->post_title }}</h4>
          @foreach($terms as $key => $term)
            <div class="text-sm
              font-light
              block"
            >{{ $term }} @if($key == 'project_unit')<span
              class="term-label
                text-sm
                font-light
              ">Unit<span
                @if( $term < 2)
                  style="display: none;"
                @endif
              >s</span></span>@endif</div>
          @endforeach
        </div>
      </a>
    </div>

    @if(++$show_tag_counter == $tag_pattern)
      @if (isset($tags[$index_tag]))
        <div class="
          grid-item float-left px-2 my-2 overflow-hidden
          w-full sm:w-1/2 lg:w-1/3 xl:w-1/4 lg:h-[200px]
          grid-item-filter
          {{ $tags[$index_tag]->slug }}
        "
          data-filter=".{{ $tags[$index_tag]->slug }}"
        >
          <a
            class="block w-full h-full hover:opacity-90 transition-all p-4 no-underline rounded-md duration-300 cursor-pointer"
            style="background-color: {{ get_field('color', $tags[$index_tag]) }};"
          >
            <img src="{{ get_field('icon', $tags[$index_tag]) }}" alt="{{ $tags[$index_tag]->name }}">
          </a>
        </div>

        @php($index_tag++)

        @if($index_tag >= count($tags))
          @php($index_tag = 0)
        @endif
      @endif

      @php($show_tag_counter = 0)
    @endif
  @endforeach
</div>
