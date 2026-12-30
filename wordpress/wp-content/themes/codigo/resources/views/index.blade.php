@extends('layouts.app')

<!-- /codigo/resources/views/index.blade.php -->
@php($page_for_posts = get_option('page_for_posts'))

@section('content')
    <div id="blogPostsWrapper"
        class="@option('layout_container')
        md:pt-[180px] md:pb-15
        lg:pt-[200px] lg:pb-20
        pt-[160px] pb-10">
        @if (!have_posts())
            <x-alert type="warning">
                {!! __('Sorry, no results were found.', 'sage') !!}
            </x-alert>

            {!! get_search_form(false) !!}
        @else
            <h1 class="pb-4">{{ single_post_title() }}</h1>

            {!! apply_filters(
              'the_content',
              get_post_field(
                'post_content',
                $page_for_posts
              )
            ) !!}

            {{-- @include('partials.tags') --}}
            @include('partials.classes')
            @include('partials.categories')
            @include('partials.sidebar-filters')

            <!-- /codigo/resources/scripts/vuecomponents/BlogPosts.vue -->
            <div id="blogPosts" class="md:mt-20 mt-10 md:mb-10 mb-5 blog-posts"></div>
            <!-- End /codigo/resources/scripts/vuecomponents/BlogPosts.vue -->
        @endif
    </div>
@endsection

<!-- End /codigo/resources/views/index.blade.php -->
