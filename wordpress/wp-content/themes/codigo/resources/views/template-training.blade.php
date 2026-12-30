{{--
  Template Name: Training
--}}

@extends('layouts.app')

<!-- /codigo/resources/views/template-training.blade.php -->

@section('content')
  @php($trainings = get_posts([
    'post_type' => 'training',
    'posts_per_page' => -1,
    'status' => 'publish',
    'order'  => 'ASC',
  ]))

  <div id="training"
    class="@option('layout_container')
      pt-[110px]
      pb-10 md:pb-15 lg:pb-20"
  >
    <div class="my-10 lg:my-20 flex justify-between">
      <span class="
        button p-2
        bg-beige
        no-underline rounded-md
        text-center font-bold
        text-sm leading-[.8rem]
      ">
        {{ __('Topic', 'codigo') }}
      </span>

      <button class="
        transition-all cursor-pointer
        p-2 no-underline rounded-md
        focus:outline-none
        text-center
        text-sm leading-[.8rem]
        font-bold
        flex items-center justify-center
        bg-lightgray hover:brightness-90"
        @click="changeViewMode"
      >
        <span v-if="mode === 'list'">
          {{ __('Grid View', 'codigo') }}
        </span>
        <span v-else>
          {{ __('List View', 'codigo') }}
        </span>
      </button>
    </div>

    <div v-if="mode === 'list'">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        @foreach($trainings as $training)
          <div class="
            overflow-hidden group p-4 relative
            min-h-[400px] flex flex-col justify-between
          ">
            <img
              class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform"
              src="{{ get_the_post_thumbnail_url($training->ID, 'full') }}" alt="{{ $training->post_title }}"
            >

            <h3 class="
              text-2xl 3xl:text-4xl
              font-bold text-white
              z-1 relative
            ">
              {{ $training->post_title }}
            </h3>

            @php($topics = get_the_terms($training->ID, 'topic'))
            @if($topics)
              <div class="flex gap-2 mt-4 flex-wrap z-1 relative">
                @foreach($topics as $topic)
                  <span class="
                    py-2 px-4 rounded-md
                    text-center font-bold
                    text-sm leading-[.8rem]
                    flex items-center justify-center
                    bg-white text-black
                  ">
                    {{ $topic->name }}
                  </span>
                @endforeach
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>

    <div v-if="mode === 'grid'">
      @foreach($trainings as $training)
        <div class="w-full grid grid-cols-1 md:grid-cols-12 gap-5 group pt-4 border-t border-black mb-4">
          <div class="grid lg:grid-cols-3 grid-cols-1 xl:gap-8 gap-5 md:col-span-7 auto-rows-min">
            <h3 class="
              text-2xl 3xl:text-4xl
              font-bold text-black group-hover:text-yellow
              z-1 relative -mt-2
            ">
              {{ $training->post_title }}
            </h3>
            <div class="flex lg:flex-col gap-2 items-center flex-wrap">
              @php($topics = get_the_terms($training->ID, 'topic'))
              @if($topics)
                @foreach($topics as $key => $topic)
                  <span class="
                    py-2 px-4 rounded-md
                    text-center font-bold
                    text-sm leading-[.8rem]
                    flex items-center justify-center
                    text-black {{ $key % 2 === 0 ? 'bg-beige' : 'bg-lightgray' }}
                  ">
                    {{ $topic->name }}
                  </span>
                @endforeach
              @endif
            </div>
            <div class="text-sm font-normal text-black">
              {{ $training->post_excerpt }}
            </div>
          </div>
          <div class="overflow-hidden min-h-[330px] relative md:col-span-5">
            <img
              class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform"
              src="{{ get_the_post_thumbnail_url($training->ID, 'full') }}" alt="{{ $training->post_title }}"
            >
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection
<!--End /codigo/resources/views/template-projects.blade.php -->
