{{--
    @name Sidebar Projects
    @desc The sidebar for Projects posts
--}}

<!-- /codigo/resources/views/partials/sidebar-projects.blade.php -->


<div id="sidebarProjects"
  class="hidden 3xl:block
    lg:w-[200px] md:w-[180px]
    sticky top-0 z-1
    h-[1px]
    left-6
    sidebar-menu"
>
  <div class="relative overflow-y-auto">
    <?php
      $sidebar_block = get_posts(array(
          'post_type' => 'wp_block',
          'name'      => 'projects-sidebar-block',
          'post_status' => 'publish',
          'numberposts' => 1,
      ));

      if (!empty($sidebar_block)) {
          //Do blocks does not run shortcodes (and tereare some shortocdes inside thses blocks)
          //echo do_blocks( '<!-- wp:block {"ref":'.$sidebar_block[0]->ID.'} /-->' );
          echo apply_filters( 'the_content', '<!-- wp:block {"ref":'.$sidebar_block[0]->ID.'} /-->' );
      }
    ?>
  </div>
</div>
<!-- /codigo/resources/views/partials/sidebar-projects.blade.php -->
