<?php

/**
 * Codigo Theme Global Custom Functions
 * php version 8.0.0
 *
 * @package    Codigo
 * @author     Pablo Rica <pablo@codigo.co.uk>
 * @license    MIT
 * @since      Codigo 0.1.5
 */


/*
 * Get the primary background color of a post card.
 *
 * @param object $selectedPost
 * @return string
 */
if (!function_exists('getCardBgColour')) {
  function getCardBgColour($selectedPost)
  {
    foreach ($selectedPost->categories as $category) {
      $bgcolor = getCategoryColour($category);
    }
    return $bgcolor;
  }
}



/*
 * Get the primary color of a category.
 *
 * @param object $category
 * @return string
 */
if (!function_exists('getCategoryColour')) {
  function getCategoryColour($category)
  {
    $color = get_field('primary_color', $category);
    if (!$color || $category->parent) {
      $color = get_field('primary_color', get_category($category->parent));
    }
    if (!$color) $color = '#00AF3F';

    return $color;
  }
}


/*
 * Get the custom terms of project_unit taxonomy.
 *
 * @param int $post_id
 * @return array
 */
if (!function_exists('getProjectUnitsGrouped')) {
  function getProjectUnitsGrouped(
    $project_id = null
  ) {
    $units = array(
      '2' => (object) array('slug' => '1-2', 'name' => '1-2'),
      '4' => (object) array('slug' => '3-4', 'name' => '3-4'),
      '6' => (object) array('slug' => '5-6', 'name' => '5-6'),
      '12' => (object) array('slug' => '7-12', 'name' => '7-12'),
      '50' => (object) array('slug' => '13-50', 'name' => '13-50')
    );
    $selectedUnit = [];
    if ($project_id) {
      $unitArr = get_the_terms($project_id, 'project_unit') ?: [];

      foreach ($unitArr as $unit) {
        foreach ($units as $key => $value) {
          if ($key >= (int) $unit->slug) {
            array_push($selectedUnit, $units[$key]);
            break;
          }
        }
      }
      return $selectedUnit;
    } else {
      return $units;
    }
  }
}


/*
 * Get all terms of given taxonomies.
 *
 * @param object $post
 * @param array $taxonomies
 * @param string $value
 * @param bool $skipUnitsGrouped
 *
 * @return array
 */
if (!function_exists('get_terms_by_taxonomies')) {
  function get_terms_by_taxonomies(
    $post,
    $taxonomies,
    $value = 'name',
    $skipUnitsGrouped = false
  ) {
    $all_terms = [];
    foreach ($taxonomies as $taxonomy) {

      $tax_terms = [];

      if (
        $taxonomy == 'project_unit'
        && !$skipUnitsGrouped
      ) {
        $terms = getProjectUnitsGrouped($post->ID);
      } else {
        $terms = get_the_terms($post->ID, $taxonomy) ?: [];
      }

      foreach ($terms as $term) {
        $tax_terms[] = $term->$value;
      }

      $all_terms[$taxonomy] = implode(' ', $tax_terms);
    }

    return $all_terms;
  }
}


/*
 * Add navigation style class to the body tag.
 *
 */
if (!function_exists('add_navigation_style_class')) {
  function add_navigation_style_class($classes)
  {
    //Check if array "$classes" contains an item starting by "navigation-"
    if (array_filter(
      $classes,
      function ($class) {
        return str_starts_with($class, 'navigation-');
      }
    )) {
      return $classes;
    }
    $classes[] = get_field('navigation_style');
    return $classes;
  }
  add_filter('body_class', 'add_navigation_style_class');
}

/*
 * Add single-service class for /services/<service> pages.
 *
 */
if (!function_exists('add_service_class')) {
  function add_service_class($classes)
  {
    // If parent URL is /services/
    if (str_contains($_SERVER['REQUEST_URI'], '/services/')) {
      $classes[] = 'single-service';
    }
    return $classes;
  }
  add_filter('body_class', 'add_service_class');
}

/**
 * Tell WordPress how to interpret our project URL structure:
 * /guides/%primary_category%/%postname%/
 * and
 * /projects/%project_location%/%project%/
 *
 * @param array $rules Existing rewrite rules
 * @return array
 */
function codigo_add_rewrite_rules($rules)
{

  $new = array();
  //Posts
  $new['guides/([^/]+)/(.+)/?$'] = 'index.php?name=$matches[2]';
  //Projects
  $new['projects/([^/]+)/(.+)/?$'] = 'index.php?project=$matches[2]';
  $new['projects/(.+)/?$'] = 'index.php?project_location=$matches[1]';

  return array_merge($new, $rules); // Ensure our rules come first
}
add_filter('rewrite_rules_array', 'codigo_add_rewrite_rules');

/**
 * Handle the '%project_category%' URL placeholder
 *
 * @param string $link The link to the post
 * @param WP_Post object $post The post object
 * @return string
 */
function codigo_filter_post_type_link($link, $post)
{
  if ($post->post_type == 'project') {
    if ($locations = get_the_terms($post->ID, 'project_location')) {
      $link = str_replace(
        '%project_location%',
        current($locations)->slug,
        $link
      );
    }
  }
  return $link;
}
add_filter('post_type_link', 'codigo_filter_post_type_link', 10, 2);


/**
 * Handle the '%primary_category%' URL placeholder
 *
 * @see https://stackoverflow.com/questions/11024040/getting-wordpress-to-automatically-show-category-permalink-for-only-specific-cat
 *
 * We use the custom %primary_category% instead of %category% because %category% is a reserved keyword in WordPress. Using it causes WordPress to add the entire category hierarchy to the URL (and we only one ONE category on the URL)
 *
 * If YOAST SEO plugin is active, we use the primary category set by the plugin. Otherwise, we use the first category of the post.
 *
 * @param string $link The link to the post
 * @param WP_Post object $post The post object
 * @return string
 */
function codigo_filter_post_link($permalink, $post)
{

  $primary_category = null;

  // Check if YOAST SEO plugin is active
  if (class_exists('WPSEO_Options')) {
    $primary_category = yoast_get_primary_term_id('category', $post->ID);
  }

  if (!$primary_category) {
    //Get the first category of the post
    $categories = get_the_category($post->ID);
    if (
      isset($categories[0])
      && is_object($categories[0])
      && isset($categories[0]->term_id)
    ) {
      $primary_category = $categories[0]->term_id;
    }
  }

  if (
    $primary_category
    && term_exists((int) $primary_category)
  ) {
    $category = get_term($primary_category);
    $permalink = str_replace(
      '%primary_category%',
      $category->slug,
      $permalink
    );
  }

  return $permalink;
}
add_filter('post_link', 'codigo_filter_post_link', 10, 2);


/**
 * Filter the category used in a post's permalink.
 *
 * @param WP_Term   $category   The category to use in the permalink.
 * @param WP_Term[] $categories Array of all categories associated with the post.
 * @param WP_Post   $post       The post in question.
 * @return WP_Term The category to use in the permalink.
 */
function  codigo_filter_link_category($category, $categories, $post)
{
  //Check if YOAST SEO plugin is active
  if (class_exists('WPSEO_Options')) {
    $primary_category = yoast_get_primary_term_id('category', $post->ID);
  }
  //$primary_category = get_post_meta( $post->ID, '_primary_category', true );
  ///guides/%category%/%postname%/

  if ($primary_category && term_exists((int) $primary_category)) {
    $category = get_term($primary_category);
  }

  return $category;
}
add_filter('post_link_category', 'codigo_filter_link_category', 10, 3);


/**
 * Remove HTML tags from content
 *
 * @param string $content The content
 * @return string
 */
function codigo_clean_content(
  $content
) {
  return  wp_strip_all_tags($content);
}

//add_filter( 'get_the_archive_title', 'codigo_clean_content' );
//add_filter( 'get_the_archive_description', 'codigo_clean_content' );


/**
 * Split post content by the first H2 tag
 *
 * @param string $content The content
 * @return string
 */
function split_post_content_by_first_h2($content)
{

  $content = apply_filters('the_content', $content);

  $split_content = [
    'before_h2' => $content,
    'h2_tag' => '',
    'after_h2' => '',
  ];

  $pattern = '/(<h2.*?>.*?<\/h2>)/i';
  $parts = preg_split($pattern, $content, 2, PREG_SPLIT_DELIM_CAPTURE);

  if (count($parts) === 3) {
    $split_content = [
      'before_h2' => $parts[0],
      'h2_tag' => $parts[1],
      'after_h2' => $parts[1] . $parts[2],
    ];

    //error_log(print_r($split_content['before_h2'], true));

    // Optionally wrap the parts
    //$content = '<div class="content-before-h2">' . $split_content['before_h2'] . '</div>';
    //$content .= '<div class="content-after-h2">' . $split_content['h2_tag'] . $split_content['after_h2'] . '</div>';
  }

  return $split_content;
}


/**
 * Get a part of the split content
 *
 * @param string $content The content
 * @param string $part The part to get
 * @return string
 */
function get_split_content_part($content, $part)
{
  $split_content = split_post_content_by_first_h2($content);
  return isset($split_content[$part]) ? $split_content[$part] : '';
}


/**
 * Replace <img> tags with <picture> tags (to take advantage of WebP images)
 *
 * @param string $content The content
 * @return string
 */
function replace_img_with_picture($content)
{
  // Regex to match all <img> tags
  $pattern = '/<img([^>]+)src="([^"]+\.(jpg|jpeg|png))"([^>]*)>/i';

  // Callback to modify matched <img> tags
  $replacement = function ($matches) {
    $img_attributes = $matches[1] . $matches[4];
    $image_src = $matches[2];
    //$webp_src = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $image_src);
    $webp_src = $image_src . '.webp';

    return '
      <picture>
        <source srcset="' . esc_url($webp_src) . '" type="image/webp">
        <img ' . $img_attributes . ' src="' . esc_url($image_src) . '">
      </picture>';
  };

  // Apply the replacement
  return preg_replace_callback($pattern, $replacement, $content);
}

// Add filter to the_content and widget_text
add_filter('the_content', 'replace_img_with_picture', 1);
add_filter('widget_text', 'replace_img_with_picture' . 1);
