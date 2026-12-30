{{--
    @name Default
    @desc The default template with an main grid as defined in tailwind.config.js. It makes sure all blocks on a page get evenly spaced without having to worry about margins or paddings.
--}}

{{--
min-h-0  !min-h-0
overflow-visible !overflow-visible

md:text-3xl  !md:text-3xl
md:text-5xl  !md:text-5xl
2xl:text-4xl !2xl:text-4xl
3xl:text-5xl !3xl:text-5xl

leading-5xl !leading-5xl

mt-auto !mt-auto mt-5 !mt-5
mb-0 !mb-0
mb-auto !mb-auto
mt-[100px]
p-0 !p-0 pt-0 !pt-0
pt-20 lg:pt-40 2xl:pr-[50%]
text-2xl  !text-2xl

w-1/2 !w-1/2
w-full
!h-[10vh]

absolute lg:absolute
z-10 !z-10
bottom-8 bottom-10
bottom-[6vh]
left-[0] !left-[0]
left-[50%] !left-[50%]
md:left-[50%] !md:left-[50%]

transform  !transform
md:transform !md:transform
-translate-x-1/2 !-translate-x-1/2
md:-translate-x-1/2 !md:-translate-x-1/2
list-disc !list-disc
whitespace-nowrap !whitespace-nowrap
 md:grid-cols-2 !md:grid-cols-2
flex flex-col !flex !flex-col
rounded-none !rounded-none
top-full bottom-[0]
sm:flex-nowrap !sm:flex-nowrap
md:flex-nowrap !md:flex-nowrap
md:justify-center !md:justify-center

gap-8 gap-16 gap-20 gap-24
lg:gap-4 lg:gap-8 lg:gap-16

--}}

<!-- /codigo/resources/views/layouts/app.blade.php -->
<a class="sr-only focus:not-sr-only" href="#main">
    {{ __('Skip to content') }}
</a>

@include('sections.header', ['show_nav' => true])

<main id="main" class="main @if(is_singular('post')) dark-mode @endif">
    @yield('content')
</main>

@hasSection('sidebar')
    <aside class="sidebar @option('header_layout_container')">
        @yield('sidebar')
    </aside>
@endif

@include('sections.footer')
<!-- End /codigo/resources/views/layouts/app.blade.php -->
