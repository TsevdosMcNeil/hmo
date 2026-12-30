<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<?php
$page_for_posts    = get_option('page_for_posts');
$page_for_projects = get_page_by_path('projects');
$body_bg_colour    = '';
$body_class        = 'overflow-x-hidden';

if (is_home()) {
  $body_bg_colour = get_field('layout_background', $page_for_posts);
  $body_class .= " ".get_field('navigation_style', $page_for_posts);
}

if (is_category()) {
  $body_bg_colour = get_field('layout_background', $page_for_posts);
  $body_class .= " ".get_field('navigation_style', $page_for_posts);
}

if (is_tax('project_location')) {
  $body_bg_colour = get_field('layout_background', $page_for_projects);
  $body_class .= " ".get_field('navigation_style', $page_for_projects);
}

if (is_single() && get_post_type() === 'post') {
  $body_class .= " navigation-light";
}

if ( !$body_bg_colour && get_field('layout_background')) {
    $body_bg_colour = get_field('layout_background');
}

$body_class .= " opacity-0";
?>

<body <?php body_class($body_class); ?>
  <?php echo $body_bg_colour ? 'style="background-color:' . $body_bg_colour . ';"' : ''; ?>
>
<?php
if(is_front_page() && get_field('show_preloader', 'option')) {
    include(locate_template('resources/views/partials/preloader.blade.php'));
}
?>
  <?php wp_body_open(); ?>
  <?php do_action('get_header'); ?>

  <div id="app">
    <?php echo view(app('sage.view'), app('sage.data'))->render(); ?>
  </div>

  <?php do_action('get_footer'); ?>
  <?php wp_footer(); ?>
</body>

</html>
