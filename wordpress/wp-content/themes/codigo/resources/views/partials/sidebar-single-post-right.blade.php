{{--
    @name Single Post Right Sidebar
    @desc The sidebar for single guide post placed on the right side.
       - The reusable block is defined in codigo/app/actions.php

--}}

<!-- /codigo/resources/views/partials/sidebar-single-post-right.blade.php -->
<div id="sidebarPostsRight"
  class="p-sidebar
    hidden 3xl:block
    lg:w-[200px] md:w-[180px]
    fixed right-6
    z-1"
>
  <div class="relative overflow-y-auto">
    <?php
      $sidebar_block = get_posts(array(
          'post_type' => 'wp_block',
          'name'      => 'single-post-sidebar-right-block',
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
<!-- End /codigo/resources/views/partials/sidebar-single-post-right.blade.php -->
