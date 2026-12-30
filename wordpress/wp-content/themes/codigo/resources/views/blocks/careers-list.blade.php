<div class="w-full {{ $block->classes }}">
  @if ($careers)
    <ul>
      @foreach ($careers as $career)
        <li class="grid grid-cols-1 lg:grid-cols-2 lg:gap-6 gap-4 pt-2 border-t border-black">
          <div>
            <h4 class="text-sm font-bold">{{ $career['title'] }}</h4>
          </div>
          <div>
            <p class="text-sm font-normal">{{ $career['excerpt'] }}</p>
            <a
              href="{{ $career['permalink'] }}"
              class="
                inline-block rounded-md p-2 my-4
                text-sm font-bold text-black no-underline
                bg-pink hover:bg-orange transition-all duration-300
              "
            >
              {{ __('Apply now', 'codigo') }}
            </a>
          </div>
        </li>
      @endforeach
    </ul>
  @else
    <p class="text-sm font-normal">{{ $block->preview ? 'Add a career...' : '' }}</p>
  @endif
</div>
