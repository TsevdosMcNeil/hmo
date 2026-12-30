<?php

/**
 * Yoast SEO Plugin customisations
 */


 add_filter( 'wpseo_next_rel_link', 'custom_remove_wpseo_next' );
 add_filter( 'wpseo_prev_rel_link', 'custom_remove_wpseo_prev' );

 /**
  * Remove the rel=”next” link
  *
  * @param string $link
  * @return bool
  */
 function custom_remove_wpseo_next() {
    return false;
 }
  /**
  * Remove the rel=”prev” link
  *
  * @param string $link
  * @return bool
  */
 function custom_remove_wpseo_prev() {
    return false;
 }
