{{--
  Template Name: Location Projects
--}}

@extends('layouts.app')

<!-- /codigo/resources/views/taxonomy-project_location.blade.php  -->

@section('content')

  {{-- get_the_archive_title() --}}
  @php($page_title = get_the_title())
  @if($title = get_field('location_title', get_queried_object()))
    @php($page_title = $title)
  @endif

  @php($page_description =  get_the_content())
  @if(get_the_archive_description())
    @php($page_description =  get_the_archive_description())
  @endif

  @include(
    'partials.project-cards',
    [
      'page_title' => $page_title,
      'page_description' => $page_description
    ]
  )

@endsection
<!--End /codigo/resources/views/taxonomy-project_location.blade.php -->
