{{--
    @name Project Cards
    @desc It displays a number of projects in a card with them main features
--}}
<!-- /codigo/resources/views/blocks/project-cards.blade.php -->
<div class="{{ $block->classes }}" style="{{ $block->inlineStyle }}">
  @if ($projects)
    <div class="w-full
        grid gap-4
        grid-cols-6">
      @foreach ($projects as $project)
        <a
          class="flex
          flex-col
          justify-start
          rounded
          lg:col-span-2 md:col-span-3 col-span-6
          bg-lightgray"
          href="{{ $block->preview ? '#' : get_permalink($project->ID) }}"
        >
          <figure class="wp-block-image size-large ">
            {!! get_the_post_thumbnail($project->ID, 'large', ['class' => 'rounded-t aspect-[383/215]']) !!}
          </figure>

          <div class="
            p-4 flex
            flex-col
            justify-between
            h-full
          ">
            <h5 class="!mb-12">
                {{ $project->post_title }}
            </h5>

            <div class="text-sm">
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
        </a>
      @endforeach
    </div>
  @else
    <p>{{ $block->preview ? 'Add an item...' : 'No items found!' }}</p>
  @endif
</div>
