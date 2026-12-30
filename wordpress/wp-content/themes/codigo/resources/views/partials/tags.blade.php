<div id="filterTags"
class="
  p-tags
  lg:inline-grid grid
  md:gap-5 gap-3
  md:mt-5 mt-3
  w-auto
  sm:grid-cols-4 grid-cols-2
">
  @php($tags = get_tags(['hide_empty' => false, 'orderby' => 'ID', 'order' => 'ASC']))
  @foreach ($tags as $tag)
    <a class="
        lg:w-[180px] w-full
        bg-beige hover:bg-lightgray transition-colors
        p-2
        no-underline rounded-md
        focus:outline-none
        text-center
        text-sm leading-[.8rem]
        font-bold
        cursor-pointer
      "
       :class="{ 'bg-lightgray': filteredTag === '{{ $tag->slug }}' }" @click="filterTag('{{ $tag->slug }}')"
      data-tag="{{ $tag->slug }}"
    >
      {{ $tag->name }}
    </a>
  @endforeach
</div>
