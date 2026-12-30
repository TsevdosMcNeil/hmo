{{--
    @name Single Post Left Sidebar
    @desc The sidebar for single guide post placed on the left side
--}}

<!-- /codigo/resources/views/partials/sidebar-single-post-left.blade.php -->
<div id="sidebarPostsLeft"
  class="p-sidebar
    w-[200px]
    fixed
    left-[20px]
    mt-[12px]
">
  <div class="transition-all">


    @include('components.categories')

    @if(isset($member_id) && $member_id)
      @include('components.author-sidebar')
    @endif

    @include('components.toggle-colour')

    {{-- <div class="px-3.5 mt-4">
      @php($sidebar_menu = get_field('sidebar_menu'))
      <div class="p-sidebar__info">
        <span class="block font-bold mb-1">Jump to</span>
        @include('components.jump-menu')
      </div>
    </div> --}}

    <div id="simpleCollapse"
      class="mb-4"
    >
      <a class="
          w-full
          bg-lightgray hover:brightness-90 transition-all
          p-2 mb-2
          no-underline rounded-md focus:outline-none
          !text-black text-center text-sm
          leading-[.8rem] font-bold
          flex items-center justify-center cursor-pointer
        "
        @click="open = !open">
        Popular Topics
      </a>
      <div
          class="tags-accordion collapse-group overflow-y-auto max-h-[30vh]"
          :class="{ 'closed': !open }"
        >
        @php($blogurl = get_permalink( get_option( 'page_for_posts' ) ))
        @php($tags = get_tags([
          'hide_empty' => false,
          'orderby' => 'ID',
          'order' => 'ASC']))

        @foreach ($tags as $tag)
          <a class="
              bg-beige hover:bg-lightgray transition-colors
              p-2 flex items-center justify-center mb-2
              no-underline rounded-md
              focus:outline-none
              text-center
              text-sm leading-[.8rem]
              !text-black
              font-bold
              cursor-pointer
            "
            href="{{ $blogurl."?tag=".$tag->slug }}"
          >
            {{ $tag->name }}
          </a>
        @endforeach
      </div>
    </div>



  </div>
</div>
<!-- End /codigo/resources/views/partials/sidebar-single-post-left.blade.php -->
