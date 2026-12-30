{{--
    @name Author Sidebar
    @desc The author card to be displayeed in the sidebar for single guide post
--}}

<!-- /codigo/resources/views/components/author-sidebar.blade.php -->

<div class="px-3.5">
  <div class="p-sidebar__info mt-0">
    <div class="p-sidebar__info__author">
      <span class="block text-bold">{{ __('Author') }}</span>
      <span>{{ get_the_title($member_id) }}</span>
    </div>
  </div>
</div>
<div class="p-sidebar__author bg-gray rounded mt-7 overflow-hidden">
  <div class="p-sidebar__author__image">
    <a href="{{ get_the_permalink($member_id) }}">
      {!! get_the_post_thumbnail($member_id, 'full', ['class' => 'w-[200px] h-[200px] object-cover']) !!}
    </a>
  </div>
  <div class="px-2.5 pt-3 pb-6">
      <span class="p-sidebar__author__title">
        Talk with the <br>
        {{ get_the_title($member_id) }}'s
        Team
      </span>
    <a href="/about/#contact-us"
      class="block text-bold no-underline"
    >Get in touch</a>
  </div>
</div>


<!-- End /codigo/resources/views/components/author-sidebar.blade.php -->
