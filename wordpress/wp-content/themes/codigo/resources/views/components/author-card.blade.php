{{--
    @name AuthorCard
    @desc The Author Card for single guide post
--}}

<!-- /codigo/resources/views/components/author-card.blade.php -->
<div
  class="small-width mt-7 overflow-hidden py-5
  grid grid-cols-[120px_1fr] gap-5
">
  <figure class="bg-gray rounded-full w-[120px] h-[120px] ">
    <a href="{{ get_the_permalink($member_id) }}">
      <img src="{{ get_the_post_thumbnail_url($member_id, 'full') }}"
        alt="{{ get_the_title($member_id) }}"
        class="w-full h-full object-cover rounded-full"
      />
    </a>
  </figure>
  <div class="text-left">
      <p><span class="font-bold">Published by</span> <span>{{ get_the_title($member_id) }}</span><br/><span>on {{ $publication_date }}</span></p>
  </div>
</div>
@if(isset($member_excerpt) && $member_excerpt)
<div class="small-width hidden lg:block">
  {!! $member_excerpt !!}
</div>
@endif
<!-- End /codigo/resources/views/components/author-card.blade.php -->

