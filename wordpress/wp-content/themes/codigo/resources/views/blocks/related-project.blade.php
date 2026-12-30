@if(is_admin())
  <div
    class="py-6 md:py-10 px-6 lg:px-8 rounded-md group no-underline block"
    style="background-color: {{ get_field('color', $tag) }}"
  >
@else
  <a
    class="py-6 md:py-10 px-6 lg:px-8 rounded-md group no-underline block"
    href="{{ get_permalink($project->ID) }}"
    style="background-color: {{ get_field('color', $tag) }}"
  >
@endif
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="overflow-hidden rounded-md ">
        <img
          src="{{ get_the_post_thumbnail_url($project->ID) }}"
          alt="{{ $project->post_title }}"
          class="w-full h-auto lg:min-h-[425px] object-cover group-hover:scale-105 transition-all duration-800"
        />
      </div>
      <div class="flex flex-col items-justified-space-between">
        <div class="mb-4">
          <p class="text-2xl md:text-3xl lg:text-4xl font-bold">
            {{ __('Related Project', 'codigo') }}
          </p>
          <h4 class="text-2xl md:text-3xl lg:text-4xl font-light group-hover:text-white transition-all duration-800">
            {{ $project->post_title }}
          </h4>
        </div>
        <div class="font-light text-sm">
          @php($location = get_terms_by_taxonomies($project, ['project_location']))
          @if(count($location) > 0)
            <p class="mb-0">{{ __('Location:', 'codigo')  }} {{ implode(', ', $location) }}</p>
          @endif

          @php($value = get_field('value', $project))
          @if($value)
            <p class="mb-0">{{ __('Value:', 'codigo') }} {{ $value }}</p>
          @endif

          @php($rental = get_field('rental', $project))
          @if($rental)
            <p class="mb-0">{{ __('Rental:', 'codigo') }} {{ $rental }}</p>
          @endif

          @php($area = get_field('timeline', $project))
          @if($area)
            <p class="mb-0">{{ __('Timeline:', 'codigo') }} {{ $area }}</p>
          @endif
        </div>
      </div>
    </div>
@if(is_admin())
  </div>
@else
  </a>
@endif
