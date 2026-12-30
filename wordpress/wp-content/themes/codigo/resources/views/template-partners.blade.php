{{--
  Template Name: Partners
--}}

@extends('layouts.app')

<!-- /codigo/resources/views/template-partners.blade.php -->
@section('content')
    <div id="blogPostsWrapper"
         class="@option('layout_container')
            md:pt-[180px] md:pb-15
            lg:pt-[200px] lg:pb-20
            pt-[160px] pb-10
        ">

        <h1 class="pb-4 text-3xl md:text-4xl 2xl:text-5xl 3xl:text-6xl">{{ get_the_title() }}</h1>

        {!! get_the_content() !!}

        <div id="filterClasses"><div></div></div>
        @include('partials.partner-categories')
        @include('partials.sidebar-partners')

        <!-- /codigo/resources/scripts/vuecomponents/Partners.vue -->
        <div id="partners" class="md:mt-20 mt-10 md:mb-10 mb-5 blog-posts"></div>
        <!-- End /codigo/resources/scripts/vuecomponents/Partners.vue -->
    </div>
@endsection

<!-- End /codigo/resources/views/template-partners.blade.php -->
