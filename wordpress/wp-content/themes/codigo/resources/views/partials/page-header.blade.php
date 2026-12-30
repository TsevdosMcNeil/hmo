{{--
    @name Header component
    @desc The post header with the title
--}}

<!-- /codigo/resources/views/partials/page-header.blade.php -->

@php($hide_title = get_field('layout_hide_title'))
@if (is_home())
    @php($hide_title = get_field('layout_hide_title', get_option('page_for_posts')))
@endif
@if (!$hide_title)

  @php($layout_hmobile_background = '#FFFFFF')
  @if( !empty(get_field('layout_hmobile_background')) )
    @php($layout_hmobile_background = get_field('layout_hmobile_background'))
  @endif

  <div class="page-header
      @option('layout_container')
  ">
    <div class="wp-block-cover is-style-full-width">
      <span aria-hidden="true"
        class="wp-block-cover__background
          has-background-dim-100
          has-background-dim"
        style="background-color:{!! $layout_hmobile_background !!}"
        ></span>
        <h1>{!! $title !!}</h1>
    </div>
  </div>
@endif
<!-- End/codigo/resources/views/partials/page-header.blade.php -->
