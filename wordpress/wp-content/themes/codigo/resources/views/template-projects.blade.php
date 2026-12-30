{{--
  Template Name: Projects
--}}

@extends('layouts.app')

<!-- /codigo/resources/views/template-projects.blade.php -->

@section('content')

  @include(
    'partials.project-cards',
    [
      'page_title' => get_the_title(),
      'page_description' => ''
    ]
  )

@endsection
<!--End /codigo/resources/views/template-projects.blade.php -->
