{{--
    @name Content Single Project
    @desc The content layout for posts
--}}

<!-- /codigo/resources/views/partials/content-single-project.blade.php -->



<article @php(post_class('h-entry'))>
    <div
      class="project-hero
        3xl:relative 3xl:z-[2]
        h-screen bg-cover bg-center bg-no-repeat
        py-8 md:py-12
        flex items-end
      "
      style="background-image: url('{{ get_the_post_thumbnail_url() }}');"
    >
      <div class="container">
        <h1 class="
          p-name
          text-3xl md:text-6xl
          project-title
        "
        >{!! $title !!}</h1>
      </div>
    </div>

    @include('partials.sidebar-projects')

    <div class="e-content container">
        @php(the_content())
    </div>

    <div id="sidebarHelper"
      class="back-to-projects container">
      <a
        href="/projects/"
        class="
          font-bold no-underline
          text-black hover:text-pink text-sm
          lg:my-10 my-6 block
        "
      >
        ← {{ __('Back to projects', 'codigo') }}
      </a>
    </div>



</article>

<!-- End /codigo/resources/views/partials/content-single-project.blade.php -->
