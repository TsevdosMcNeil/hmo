



<!-- /codigo/resources/views/partials/project-cards.blade.php -->
<?php

    $tags = get_terms([
      'taxonomy' => 'project_tag',
      'hide_empty' => false,
      'orderby' => 'ID',
    ]);

    $sort_by                  = get_field('sort_by');
    $priority                 = get_field('priority');
    $query_order_by           = 'menu_order';
    $query_order              = 'DESC';
    $query_ignore_custom_sort = FALSE;

    $priority_projects = [];
    $exclude_projects  = [];

    switch ($sort_by) {
      case 'date_desc':
        $query_order_by           = 'date';
        $query_ignore_custom_sort = TRUE; // ignore advanced-post-types-order plugin
        break;
      case 'date_asc':
        $query_order_by           = 'date';
        $query_order              = 'ASC';
        $query_ignore_custom_sort = TRUE; // ignore advanced-post-types-order plugin
        break;
      case 'title_asc':
        $query_order_by           = 'title';
        $query_order              = 'ASC';
        $query_ignore_custom_sort = TRUE;
        break;
      case 'title_desc':
        $query_order_by           = 'title';
        $query_ignore_custom_sort = TRUE;
        break;
    }

    if($priority ) {
      $priority_projects = get_field('priority_projects');

      $priority_projects = array_map(function($project) {
        return $project['project_object'];
      }, $priority_projects);

      $exclude_projects = array_map(function($project) {
        return $project->ID;
      }, $priority_projects);
    }

    $projects = get_posts([
      'post_type'          => 'project',
      'posts_per_page'     => -1,
      'status'             => 'publish',
      'orderby'            => $query_order_by,
      'order'              => $query_order,
      'post__not_in'       => $exclude_projects,
      'ignore_custom_sort' => $query_ignore_custom_sort,
    ]);

    if($priority_projects) {
      $projects = array_merge($priority_projects, $projects);
    }

    //$tag_pattern = round(count($projects) / count($tags))

    $tag_pattern = 4
  ?>
  <div id="projects"
  class="@option('layout_container')
    pt-[180px] lg:pt-[200px]
    pb-10 md:pb-15 lg:pb-20"
>
  <h1 id="projectsTitle"
    class="md:text-5xl">
    {{ $page_title }}
  </h1>



  <div id="projectsFiltersTabs"
    class="filters
      my-10 lg:my-20"
  >
    @include('partials.project-tags', ['tags' => $tags])

    @include('partials.project-categories')
  </div>


    <div id="projectsDescription"
      class="-mt-5 lg:-mt-10
      mb-5 lg:mb-10"
    >
    @if($page_description)
      {!! $page_description !!}
    @endif
    </div>


  @include('partials.project-grid', ['projects' => $projects])

</div>
<!--End /codigo/resources/views/partials/project-cards.blade.php -->
