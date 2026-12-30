{{--
    @name Sidebar Calculators
    @desc The sidebar for Calculators pages
--}}

<!-- /codigo/resources/views/partials/sidebar-calculators.blade.php -->


<div id="sidebarCalculators"
  class="hidden 3xl:block
    lg:w-[200px] md:w-[180px]
    fixed z-1
    left-6
    sidebar-menu"
>
  <div class="relative overflow-y-auto">
    <?php
      $sidebar_block = get_posts(array(
          'post_type' => 'wp_block',
          'name'      => 'calculators-sidebar-block',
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
<!-- /codigo/resources/views/partials/sidebar-calculators.blade.php -->
