{{--
    @name Header
    @desc The sites header rendered on each page.
--}}
<!-- /resources/views/sections/header.blade.php -->
<?php
$customLogo     = get_field('layout_custom_logo');
$customMenu     = get_field('layout_custom_menu');

$page_for_posts    = get_option( 'page_for_posts' );
$page_for_projects = get_page_by_path('projects');

$quoteBg = '';
if(get_field('layout_quote_background')) {
  $quoteBg = get_field('layout_quote_background');
}
$quoteBgHover = '';
if(get_field('layout_quote_background_hover')) {
  $quoteBgHover = get_field('layout_quote_background_hover');
}
$portfBg = '';
if(get_field('layout_portfolio_background')) {
    $portfBg = get_field('layout_portfolio_background');
}
$portfBgHover = '';
if(get_field('layout_portfolio_background_hover')) {
  $portfBgHover = get_field('layout_portfolio_background_hover');
}
if(is_home() || is_category()) {
  $quoteBg = get_field('layout_quote_background', $page_for_posts);
  $quoteBgHover = get_field('layout_quote_background_hover', $page_for_posts);
  $portfBg = get_field('layout_portfolio_background', $page_for_posts);
  $portfBgHover = get_field('layout_portfolio_background_hover', $page_for_posts);
}
if (is_tax('project_location')) {
  $quoteBg = get_field('layout_quote_background', $page_for_projects);
  $quoteBgHover = get_field('layout_quote_background_hover', $page_for_projects);
  $portfBg = get_field('layout_portfolio_background', $page_for_projects);
  $portfBgHover = get_field('layout_portfolio_background_hover', $page_for_projects);
}

?>
<div id="wrapperMainMenu"
  class="fixed
  z-50
  w-screen"
>
<header id="mainMenu"
  class="banner
    w-full
    transition-all
    duration-300
    ease-in-out
    scroll-header"
>
  <nav class="nav-primary
    relative
    flex flex-wrap
    gap-1 xl:gap-6
    items-end justify-between lg:justify-between
    py-5
    mx-auto
    z-20
    @option('header_layout_container')
  "
    aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}"
    :class="{ '!fixed left-0 right-0 collapse-open': this.menuCollapse }">
    <div class="flex flex-wrap
      items-start justify-between
      w-auto
      lg:mr-8"
    >
      @if($customLogo)
        <img src="{{ $customLogo }}"
          alt=""
          class="icon-black w-auto md:h-[85px] h-[65px]"
        >
      @else
        <a class="brand relative"
          href="{{ home_url('/') }}"
          alt="{{ $siteName }}"
        >
          @include('icons.logo', [
              'svg_width'  => '290',
              'svg_height' => '55',
              'svg_class'  => 'icon-black w-[200px] md:w-[290px] h-auto',
              'fill_class' =>  'black'
          ])
          @include('icons.logo', [
            'svg_width'  => '290',
            'svg_height' => '55',
            'svg_class'  => 'icon-white w-[200px] md:w-[290px] h-auto absolute top-0 opacity-0',
            'fill_class' =>  'white'
          ])
        </a>
      @endif
    </div>

    @if ($show_nav && !$customMenu)
        <div class="hidden text-center md:flex md:items-center flex-1">
          {{-- there is a filter for
            this menu defined in
            wp-content/themes/codigo/app/filters.php
            --}}
            {!! wp_nav_menu([
              'menu' => 'Top Menu',
              'container' => '',
              'menu_class' => 'nav items-center list-none flex w-full',
              'menu_id' => 'top-menu',
              'echo' => false,
            ]) !!}
        </div>

        <div class="menu-actions flex gap-4">
            <div class="menu-action__search
              relative
              cursor-pointer"
              :class="{ 'invisible': this.menuCollapse }"
              @click="this.toggleSearch"
            >
              @include('icons.search', [
                'svg_width'  => '30',
                'svg_height' => '32',
                'svg_class'  => 'icon-black',
                'stroke_class' => 'black'
              ])
              @include('icons.search', [
                'svg_width'  => '30',
                'svg_height' => '32',
                'svg_class'  => 'icon-white absolute opacity-0 top-0',
                'stroke_class' => 'white'
              ])
            </div>
            <div class="menu-action__dropdown">
                <button class="button-toggler
                  relative
                  focus:outline-none
                  bg-teal-600
                  rounded
                  h-[30px]"
                  @click="this.toggleMenu">
                    <span class="block
                          mb-[9px] h-[4px] w-6
                          text-black
                          transform
                          transition duration-500 ease-in-out"
                        :class="{ 'rotate-45 translate-y-[13px]': this.menuCollapse }"></span>
                    <span class="block
                          mb-[9px] h-[4px] w-6
                          text-black
                          transform
                          transition duration-500 ease-in-out"
                        :class="{ 'opacity-0': this.menuCollapse }"></span>
                    <span class="block
                        h-[4px] w-6
                        text-black
                        transform
                        transition duration-500 ease-in-out"
                        :class="{ '-rotate-45 -translate-y-[13px]': this.menuCollapse }"></span>
                </button>
            </div>
        </div>
    @endif

    @if($customMenu)
      <div class="text-center flex lg:items-center flex-1">
        {!! wp_nav_menu([
          'menu' => $customMenu,
          'container' => '',
          'menu_class' => 'nav items-center list-none flex w-full justify-end gap-2',
          'menu_id' => 'custom-menu',
          'echo' => false,
        ]) !!}
      </div>
    @endif
  </nav>

  <div class="header-dropdown
      fixed
      w-screen h-full
      pt-[140px] pb-8
      z-10
      animate-appearsbigmenu
    "
    style="background-color: @option('menu_bg_color'); display: none;"
    :class="{ '!bg-beige': this.searchCollapse }"
    v-show="this.menuCollapse"
  >
      <div class="flex h-full container"
        v-show="!this.searchCollapse"
      >
          <div class="menu-left-column
            hidden lg:flex
            flex-1 flex-col
            justify-end
            items-start">
              @php(dynamic_sidebar('sidebar-header-left'))
          </div>
          <div class="flex flex-col lg:w-[565px] xl:w-[595px] items-justified-space-between">
              {!! wp_nav_menu([
                  'theme_location' => 'primary_navigation',
                  'container' => '',
                  'menu_class' => 'nav items-center list-none w-full',
                  'menu_id' => 'primary-menu',
                  'echo' => false,
              ]) !!}

              {!! wp_nav_menu([
                  'menu' => 'Secondary Menu',
                  'container' => '',
                  'menu_class' => 'nav items-center list-none w-full',
                  'menu_id' => 'secondary-menu',
                  'echo' => false,
              ]) !!}

              <div class="flex gap-4 lg:gap-8 contact-info">
                  @php(dynamic_sidebar('sidebar-header-right'))
              </div>
          </div>
      </div>

      <div v-show="this.searchCollapse"
        class="flex h-full container"
      >
          <div v-if="this.searchResults.length > 0 || this.noResults"
              class="h-full w-full search-result flex flex-col">
              <div class="search-result__title mt-8 mb-12">Search results for ‘@{{ search }}’</div>

              <ul class="list-none search-result__list flex-1 overflow-y-auto" v-if="!this.noResults">
                  <li v-for="result in searchResults" class="border-t">
                      <a :href="result.url"
                         target="_blank"
                          class="text-black block md:flex hover:underline pt-1 pb-10 no-underline">
                          <h4 class="title basis-5/12 !mb-2 md:!mb-0 pr-4 font-bold">@{{ result.title }}</h4>
                          <p class="content basis-7/12">@{{ result.excerpt }}</p>
                      </a>
                  </li>
              </ul>

              <div v-if="this.noResults">
                  <p class="text-black">No results found</p>
              </div>
          </div>

          <div v-else
            class="h-full w-full flex items-center"
          >
              <form v-if="!isLoading"
                class="search-form w-full"
                @submit="this.handleSearch"
              >
                <input v-model="search"
                  type="text"
                  class="w-full rounded mb-4 focus:outline-none"
                  placeholder="Type to Search"
                >
                <button :disabled="this.isSearchDisabled"
                    class="btn-primary">Submit</button>
              </form>

              <div v-if="isLoading" class="w-full flex justify-center items-center">
                  <div class="border-black h-10 w-10 animate-spin rounded-full border-4 border-t-honeydew"></div>
              </div>
          </div>
      </div>
  </div>

</header>
</div>
<!-- End /resources/views/sections/header.blade.php -->
<style>
  #top-menu {
    @if($quoteBg)
      --quote-bg-color: {{ $quoteBg }};
    @endif

    @if($quoteBgHover)
      --quote-bg-color-hover: {{ $quoteBgHover }};
    @endif

    @if ($portfBg)
      --portfolio-bg-color: {{ $portfBg }};
    @endif

    @if ($portfBgHover)
      --portfolio-bg-color-hover: {{ $portfBgHover }};
    @endif
  }
</style>
