<?php
/**
 *    @name Preloader
 *    @desc Preloader Description
 *     - The reusable block is defined in codigo/app/actions.php
*/
?>
<!-- /codigo/resources/views/partials/preloader.blade.php -->
<div id="preloader"
  class="fixed hidden
    top-0 left-0 w-full h-full
    transition-all duration-1000"
    data-duration="<?php echo get_field('preloader_duration', 'option'); ?>"
>
    <?php
      $reusable_block = get_posts(array(
          'post_type' => 'wp_block',
          'name'      => 'preloader-block',
          'post_status' => 'publish',
          'numberposts' => 1,
      ));

      if (!empty($reusable_block)) {
          echo apply_filters( 'the_content', '<!-- wp:block {"ref":'.$reusable_block[0]->ID.'} /-->' );
      }
    ?>
</div>
<!-- End /codigo/resources/views/partials/preloader.blade.php -->
