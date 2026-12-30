<!-- /codigo/resources/views/partials/project-categories.blade.php  -->
<?php
  $page_for_projects  = get_page_by_path('projects');
  $projects_title     = $page_for_projects->post_title;
  $projects_desc      = $page_for_projects->post_content;
  $seo_projects_title = '';
  $seo_projects_desc  = '';

  if ( class_exists('WPSEO_Taxonomy_Meta')) {
    $seo_projects_title = YoastSEO()->meta->for_post($page_for_projects->ID)->title;
    //error_log('SEO title '.print_r($seo_title , true));
    $seo_projects_desc = YoastSEO()->meta->for_post($page_for_projects->ID)->description;
    //error_log('SEO desc '.print_r( $data_seodesc , true));
  }

  //error_log('projects_title  '.print_r($projects_title  , true));
  //error_log('projects_desc '.print_r($projects_desc , true));
  //error_log('seo_projects_title '.print_r($seo_projects_title , true));
  //error_log('seo_projects_desc '.print_r($seo_projects_desc , true));

  $data_title    = htmlspecialchars($projects_title ?? '', ENT_QUOTES, 'UTF-8');
  $data_desc     = htmlspecialchars($projects_desc ?? '', ENT_QUOTES, 'UTF-8');
  $data_seotitle = htmlspecialchars($seo_projects_title ?? '', ENT_QUOTES, 'UTF-8');
  $data_seodesc  = htmlspecialchars($seo_projects_desc ?? '', ENT_QUOTES, 'UTF-8');
?>
<div id="filterCategoriesWrap"
  class="lg:flex items-start flex-wrap project-categories"
  data-deftitle="{{  $data_title }}"
  data-defdesc="{{ $data_desc  }}"
  data-defseotitle="{{ $data_seotitle }}"
  data-defseodesc="{{ $data_seodesc }}"
>
  <div class="
    sm:inline-grid grid
    gap-y-2 gap-x-4
    mt-2
    w-full lg:w-auto
    grid-cols-2 sm:grid-cols-5 xl:grid-cols-5
    xl:mr-4 mr-0
  ">
    @php($taxonomies = [
      'project_unit',
      'project_category',
      'project_location',
      'project_service',
      'project_resident'
    ])

    @foreach($taxonomies as $taxslug)

    {{-- @php(error_log(print_r($terms_slugs, true))) // project_location --}}

      @php($taxonomy = get_taxonomy($taxslug))
      @php($terms = get_terms([
        'taxonomy' => $taxonomy->name,
        'hide_empty' => false,
        'orderby' => 'ID',
      ]))

      <div class="button-group
        w-full  lg:w-[180px]"
        data-filter-group="{{ $taxonomy->name }}"
      >
        <label class="
          transition-all cursor-pointer
          p-2 taxonomy-label
          no-underline rounded-md
          focus:outline-none
          text-center
          text-sm leading-[.8rem]
          font-bold
          flex items-center justify-center
          bg-lightgray hover:brightness-90
        "
        >
          {{ $taxonomy->label }}
        </label>
        <ul class="rounded-md mt-2
          bg-gray
          overflow-hidden
          hidden"
          {{--
          @if(is_tax('project_location') && $taxslug == 'project_location')
            style="display: block;"
          @endif
          --}}
        >
          @if($taxonomy->name == 'project_unit')
            @php( $terms = getProjectUnitsGrouped())
          @endif

          @foreach($terms as $term)
          <?php

          if($taxonomy->name == 'project_location') {

            $data_title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $title = get_field('location_title', $term);
            //error_log('title '.print_r($title, true));
            if ($title !== null) {
              $data_title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            }

            if(isset($term->description)) {
              $data_desc = htmlspecialchars($term->description, ENT_QUOTES, 'UTF-8');
            }

            if (class_exists('WPSEO_Taxonomy_Meta') && isset($term->term_id)) {
              $meta_title = WPSEO_Taxonomy_Meta::get_term_meta($term->term_id, 'project_location', 'title');
              $meta_desc  = WPSEO_Taxonomy_Meta::get_term_meta($term->term_id, 'project_location', 'desc');

              if ($meta_title !== null) {
                $data_seotitle = htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8');
              }

              if ($meta_desc !== null) {
                $data_seodesc = htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8');
              }
            }
          }
          ?>
          <li>
            <a class="
              block button
              transition-all
              bg-beige hover:text-orange
              px-2 py-1.5
              no-underline
              focus:outline-none
              text-sm leading-[.8rem]
              cursor-pointer
            "
              data-filter=".{{ htmlspecialchars($term->slug ?? '', ENT_QUOTES, 'UTF-8') }}"
              data-title="{{ $data_title }}"
              data-desc="{{ $data_desc }}"
              data-seotitle="{{ $data_seotitle }}"
              data-seodesc="{{ $data_seodesc }}"
            >
              {{ $term->name }}
            </a>
          </li>
        @endforeach

        </ul>

        <label class="
          py-2 pl-2 pr-4 taxonomy-label
          rounded-md mt-2
          text-sm leading-[.8rem]
          bg-beige relative
          active-filter hidden
        "
        >
        </label>
      </div>
    @endforeach
  </div>
</div>
<!-- End /codigo/resources/views/partials/project-categories.blade.php  -->
