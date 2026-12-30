<!-- /codigo/resources/views/blocks/projects-carousel.blade.php -->
<div class="w-full {{ $block->classes }}">
  @foreach($tagProjects as $key => $tagProject)
    <div class="smooth-carousel
      flex
      items-center
      w-full
      mb-[1.25rem]
      overflow-hidden
    ">
      <div
        class="tiny-carousel flex"
        data-direction="{{ $key % 2 === 0 ? 'forward' : 'backward' }}"
        data-speed="{{ $speed }}"
      >
        @foreach($tagProject->projects as $project)
          @if (!$project)
            <div class="w-full">
              <a
                href="/projects/?tag={{ $tagProject->tag->slug }}"
                class="block p-4 no-underline rounded-md hover:opacity-90 transition-all duration-300 h-full w-full"
                style="background-color: {{ $tagProject->tag->background_color }};
              ">
                <img src="{{ $tagProject->tag->icon }}" alt="{{ $tagProject->tag->name }}">
              </a>
            </div>
          @else
            <div class="w-full">
              <a
                href="{{ get_permalink($project->ID) }}"
                class="block h-[175px] group relative rounded-md overflow-hidden no-underline w-full"
              >
                <img
                  src="{{ $project->featured_image }}" alt="{{ $project->post_title }}"
                  class="w-full h-full object-cover"
                >
                <div class="
                  content p-4 group-hover:opacity-100 opacity-0
                  absolute top-0 left-0 w-full h-full
                  bg-black bg-opacity-60 transition-all duration-300
                  text-white
                ">
                  <h4 class="text-base font-bold !mb-2">{{ $project->post_title }}</h4>
                  @foreach($project->terms as $term)
                    <span class="text-sm font-light block">{{ $term }}</span>
                  @endforeach
                </div>
              </a>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  @endforeach
</div>
<!-- End /codigo/resources/views/blocks/projects-carousel.blade.php -->
