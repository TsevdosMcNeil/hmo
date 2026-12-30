<template>
  <!-- /codigo/resources/scripts/vuecomponents/BlogPosts.vue -->

  <!-- "Grid /List View" switch -->
  <div class="hidden md:flex
    gap-2 items-center
    mb-4
  ">
    <span
      class="text-sm font-bold cursor-pointer"
      :class="{ 'text-pink': layout === 'grid' }"
      @click="layout = 'grid'"
    >
      Grid View
    </span>
    <label class="switch-input">
      <input type="checkbox" @click="toggleLayout" :checked="layout === 'list'" />
      <span class="slider round"></span>
    </label>
    <span
      class="text-sm font-bold cursor-pointer"
      :class="{ 'text-pink': layout === 'list' }"
      @click="layout = 'list'"
    >
      List View
    </span>
  </div>

  <!-- Grid view -->
  <div class="grid gap-4 grid-cols-6" v-if="(!isLoading || posts.length > 0) && layout === 'grid'">
    <article
      v-for="post in posts"
      :key="post.id"
      class="flex flex-col justify-start rounded relative overflow-hidden lg:col-span-2 md:col-span-3 col-span-6"
      :class="{
        'lg:!col-span-4': post.orientation === 'horizontal',
        'md:!col-span-6': post.last,
      }"
      :style="{ backgroundColor: post.bg_color }"
    >
      <a
        :href="post.permalink"
        :class="{
          'lg:h-full': post.orientation === 'horizontal',
          'md:h-full': post.last,
        }"
      >
        <img
          :src="post.thumbnail"
          class="rounded-t aspect-[383/215] w-full object-cover h-full"
          :class="{
            'lg:rounded-b': post.orientation === 'horizontal',
            'md:rounded-b': post.last,
          }"
        />
      </a>

      <div
        class="p-4 flex flex-col justify-start"
        :class="{
          'lg:absolute bottom-0 right-2 lg:max-w-[370px] lg:rounded-t':
            post.orientation === 'horizontal',
          'md:absolute md:max-w-[370px] md:rounded-t': post.last,
          'h-full': post.orientation === 'vertical',
        }"
        :style="{ backgroundColor: post.bg_color }"
      >
        <h5>
          <a :href="post.permalink" class="no-underline">
            {{ post.title }}
          </a>
        </h5>
        <div class="my-3 line-clamp-3 mb-7 text-sm">{{ post.excerpt }}</div>

        <div class="flex
          items-end
          justify-between
          gap-2
        ">
          <ul class="mt-auto flex gap-2 flex-wrap">
            <li v-for="category in post.categories" :key="category.id">
              <span
                class="inline-block font-bold bg-green px-2 py-1 text-sm no-underline rounded focus:outline-none"
                :style="{ backgroundColor: category.color }"
              >
                {{ category.name }}
              </span>
            </li>
          </ul>

          <span v-if="post.reading_time"
            class="text-sm
              tracking-tight
              text-black
              flex-shrink-0"
            >
            {{ post.reading_time }}
          </span>
        </div>
      </div>
    </article>
  </div>

  <!-- List view -->
  <div v-if="(!isLoading || posts.length > 0) && layout === 'list'">
    <a
      v-for="post in posts"
      :key="post.id"
      :href="post.permalink"
      class="w-full grid grid-cols-1 md:grid-cols-12 gap-5 pt-4 border-t border-black mb-4 no-underline"
    >
      <div class="grid lg:grid-cols-3 grid-cols-1 xl:gap-8 gap-5 md:col-span-9 auto-rows-min">
        <h5 class="text-2xl font-bold text-black">
            {{ post.title }}
        </h5>
        <div class="flex lg:flex-col gap-2 items-start flex-wrap">
          <span
            v-for="(category, index) in post.categories" :key="category.id"
            class="
              py-2 px-4 rounded-md
              text-center font-bold
              text-sm leading-[.8rem]
              flex items-center justify-center
              text-black
            "
            :class="{
              'bg-beige': index % 2 === 0,
              'bg-lightgray': index % 2 !== 0,
            }"
          >
            {{ category.name }}
          </span>
        </div>
        <div class="text-sm font-normal text-black">
          {{ post.excerpt }}

          <p class="font-bold">{{ post.reading_time }}</p>
        </div>
      </div>
      <div class="overflow-hidden min-h-[190px] relative md:col-span-3 rounded-md">
        <img
          class="absolute inset-0 w-full h-full object-cover"
          :src="post.thumbnail"
          :alt="post.title"
        >
      </div>
    </a>
  </div>

  <!-- No Results (loaded == True -> Avoid "no results" message on the fisr load) -->
  <div
    v-if="!isLoading && loaded && posts.length === 0"
    class="flex justify-center"
  >
    <p class="text-black">No results found</p>
  </div>

  <!-- Load More Button -->
  <div class="flex justify-center mt-10" v-if="hasLoadMore && !isLoading">
    <button
      @click="loadMorePosts"
      class="bg-gray hover:brightness-90 text-black transition duration-300 ease-in-out px-4 py-2 rounded-sm font-bold tracking-tight"
    >
      Load More
    </button>
  </div>

  <div v-if="isLoading" class="w-full flex justify-center items-center mt-10">
    <div
      class="border-black h-10 w-10 animate-spin rounded-full border-4 border-t-honeydew"
    ></div>
  </div>
</template>

<script>
//console.log('VUE Posts loaded')
import { emitter } from "../app.js";

export default {
  data() {
    return {
      posts: [],
      isLoading: false,
      loaded: false,
      noResults: false,
      page: 1,
      totalPages: 0,
      currentCategory: null,
      currentTag: null,
      currentClass: null,
      emitPostClass: false,
      layout: 'grid',
    };
  },
  mounted() {
    emitter.on("fireFilterCategory", (filteredCategory) => {
      this.currentCategory = filteredCategory;
      this.posts = [];
      this.page = 1;
      this.totalPages = 0;
      this.getPosts();
      this.loaded = true;
    });
    emitter.on("fireFilterTag", (filteredTag) => {
      this.currentTag = filteredTag;
      this.posts = [];
      this.page = 1;
      this.totalPages = 0;
      this.getPosts();
      this.loaded = true;
    });
    emitter.on("fireFilterClass", (filteredClass) => {
      this.currentClass = filteredClass;
      this.posts = [];
      this.page = 1;
      this.totalPages = 0;
      this.getPosts();
      this.loaded = true;
    });
    emitter.on("fireFilterReset", () => {
      this.currentCategory = null;
      this.currentTag = null;
      this.currentClass = null;
      this.posts = [];
      this.page = 1;
      this.totalPages = 0;
      this.getPosts();
      this.loaded = false;
    });

   //When scroll reaches bottom of the page, load more posts
    window.onscroll = () => {
      if (
        ( window.innerHeight + window.scrollY*5/2 >= document.body.offsetHeight )
        && this.hasLoadMore
      ) {
        this.loadMorePosts();
      }
    };
    //ajaxObject is defined in codigo/app/setup.php
    if (typeof ajaxObject !== "undefined" ) {
      if( ajaxObject.tag) {
        this.currentTag = ajaxObject.tag;
        this.getPosts();
        this.loaded = true;
      }
      if( ajaxObject.class) {
        this.currentClass = ajaxObject.class;
        this.emitPostClass = true;
        this.getPosts();
        this.loaded = true;
      }
    }

    setTimeout(() => {
      if (this.emitPostClass) {
        emitter.emit('firePostClass', this.currentClass);
      }
      if (!this.loaded) {
        this.getPosts();
      }
    }, 1000);
  },
  computed: {
    hasLoadMore() {
      return this.page < this.totalPages;
    },
  },
  methods: {
    getPosts() {
      if (typeof ajaxObject === "undefined") {
        return;
      }

      this.isLoading = true;

      const params = new URLSearchParams();
      params.append("action", "get_posts");
      params.append("page", this.page);

      if (this.currentCategory) {
        params.append("category", this.currentCategory);
      }

      if (this.currentTag) {
        params.append("tag", this.currentTag);
      }

      if (this.currentClass) {
        params.append("class", this.currentClass);
      }

      fetch(ajaxObject.ajaxurl + "?" + params.toString(), {
        method: "GET",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
          "X-WP-Nonce": ajaxObject.nonce,
        },
      })
        .then((response) => response.json())
        .then((response) => {
          const data = response?.data;

          if (data.posts.length === 0) {
            this.noResults = true;
            this.posts = [];

            emitter.emit('postsLoaded', []);
            return;
          }

          data.posts.forEach((post, index) => {
            if (index === 3 || index === 6) post.orientation = "horizontal";
            else post.orientation = "vertical";

            post.last = (index + 1) % 7 === 0;

            this.posts.push(post);
          });
          this.totalPages = data?.total_pages;
          this.page = data?.current_page;

          emitter.emit('postsLoaded', this.posts);
        })
        .catch((error) => console.error(error))
        .finally(() => {
          this.isLoading = false;
        });
    },
    loadMorePosts() {
      this.page++;
      this.getPosts();
    },
    toggleLayout() {
      this.layout = this.layout === 'grid' ? 'list' : 'grid';
    },
  },
};
</script>
