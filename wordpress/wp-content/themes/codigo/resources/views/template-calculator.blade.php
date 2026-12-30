{{--
  Template Name: Single Calculator
--}}

@extends('layouts.app')

<!-- /codigo/resources/views/template-calculator.blade.php -->

@include('partials.sidebar-calculators')

@section('content')
  <div id="calculator" class="@option('layout_container') pt-[110px] pb-10 md:pb-15 lg:pb-20">
    <a
      href="/resources/"
      class="3xl:hidden
        font-bold no-underline
        text-black hover:text-pink text-sm
        lg:my-10 my-6 block
      "
    >
      ← {{ __('Back to Tools', 'codigo') }}
    </a>

    @php(the_content())
  </div>
@endsection

<!--End /codigo/resources/views/template-calculator.blade.php -->
