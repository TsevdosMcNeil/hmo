{{--
    @name Content Single Member
    @desc The content layout for posts
--}}

<!-- /codigo/resources/views/partials/content-single.blade.php -->
<article @php(post_class('h-entry'))>
  <div class="pt-[180px] lg:pt-[200px] pb-10 md:pb-15 lg:pb-20 container">
    <div class="flex gap-8 items-end h-full md:flex-row flex-col relative">
      <div class="absolute md:top-0 -top-8 right-0">
        <a
          href="/about/people/"
          class="close-modal text-2xl text-black outline-none"
        >✕</a>
      </div>
      <div class="w-full md:w-3/5 xl:w-1/2 aspect-[3/4]">
        <img src="{{ get_the_post_thumbnail_url() }}"
             alt="{{ get_the_title() }}"
             class="w-full h-full object-cover rounded-lg"
        />
      </div>
      <div class="w-full md:w-2/5 xl:w-1/2 md:pt-8">
        <div class="md:max-w-[360px] ml-auto mr-0">
          <h2 class="text-[1.6rem] font-bold text-black tracking-tight">
            {{ get_the_title() }}
          </h2>
          <span class="text-[1.4rem] text-black tracking-tight font-normal">
            {{ get_field('member_position') }}
          </span>
          <div class="text-black mt-6 tracking-tight text-sm leading-[1rem] font-light md:!mb-0 !mb-10">
            {{ the_content() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</article>
