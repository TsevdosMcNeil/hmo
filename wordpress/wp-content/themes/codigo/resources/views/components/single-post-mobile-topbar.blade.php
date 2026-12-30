{{--
    @name Single Post Mobile Topbar
    @desc The mobile topbar for single guide post to be dipslayed in mobile view
--}}

<!-- /codigo/resources/views/components/single-post-mobile-topbar.blade.php -->
<div class="mt-[12px]">
  @include('components.toggle-colour')

  @include('components.categories')
</div>

@if ($member_id)
  @include('components.author-card')
@endif

<!-- End /codigo/resources/views/components/single-post-mobile-topbar.blade.php -->

