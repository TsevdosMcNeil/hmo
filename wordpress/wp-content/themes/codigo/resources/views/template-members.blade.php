{{--
  Template Name: Members
--}}

@extends('layouts.app')

<!-- /codigo/resources/views/template-members.blade.php -->
@section('content')
  <div id="members" class="@option('layout_container') pt-[180px] md:pb-15 lg:pt-[200px] lg:pb-20 pb-10">
    @php($members = get_posts([
      'post_type' => 'member',
      'posts_per_page' => -1,
      'status' => 'publish',
      'order'  => 'ASC',
    ]))

    @php($memberGroups = array_chunk($members, 12))

    @foreach($memberGroups as $members)
      <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-4 mb-4">
        @foreach($members as $key => $member)
          <div class="member-card">
            <div
              class="cursor-pointer max-w-[280px] mx-auto"
              data-title="{{ $member->post_title }}"
              data-position="{{ get_field('member_position', $member->ID) }}"
              data-description="{{ $member->post_content }}"
              data-image="{{ get_the_post_thumbnail_url($member->ID) }}"
              @click="openModal($event)"
            >
              <div class="
                overflow-hidden relative
                xl:h-[400px] lg:h-[380px] h-[350px]
                w-full rounded"
              >
                <img src="{{ get_the_post_thumbnail_url($member->ID) }}"
                     alt="{{ $member->post_title }}"
                     class="absolute w-full h-full top-0 left-0 object-cover transition-all pointer-events-none"
                />
              </div>

              <div class="my-4">
                <h4 class="text-black tracking-tight text-sm font-bold z-1 w-full pointer-events-none">
                  {{ $member->post_title }}
                </h4>
                <span class="text-black tracking-tight text-sm z-1 pointer-events-none font-normal">
                  {{ get_field('member_position', $member->ID) }}
                </span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endforeach

    <div class="modal
        bg-beige
        z-50 fixed
        inset-0
        hidden"
      ref="modal"
    >
      <div class="container md:pt-10 pt-14 pb-10 h-screen overflow-y-auto">
        <div class="flex gap-8 items-end h-full md:flex-row flex-col relative">
          <div class="absolute md:top-0 -top-8 right-0">
            <button class="close-modal text-2xl text-black" @click="closeModal">✕</button>
          </div>
          <div class="w-full md:w-3/5 xl:w-1/2 aspect-[3/4]">
            <img :src="modal.image"
                 :alt="modal.title"
                 class="w-full h-full object-cover rounded-lg"
            />
          </div>
          <div class="w-full md:w-2/5 xl:w-1/2">
            <div class="md:max-w-[360px] ml-auto mr-0">
              <h2 class="text-[1.6rem] font-bold text-black tracking-tight">
                @{{ modal.title }}
              </h2>
              <span class="text-[1.4rem] text-black tracking-tight font-normal">
                @{{ modal.position }}
              </span>
              <p class="text-black mt-6 tracking-tight text-sm leading-[1rem] font-light md:!mb-0 !mb-10"
                 v-html="modal.description">
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
<!-- End /codigo/resources/views/template-members.blade.php -->
