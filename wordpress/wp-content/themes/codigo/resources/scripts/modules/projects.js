import Isotope from 'isotope-layout';

const projects = () => {
  function loadProjectsIsotope($) {
    // Get grid element
    const grid = document.getElementById('grid');

    if (!grid) {
      return;
    }

    // Initialize Isotope
    const iso = new Isotope(grid, {
      itemSelector: '.grid-item',
      percentPosition: true,
      layoutMode: 'masonry',
      masonry: {
        columnWidth: '.grid-sizer',
      }
    });

    if( typeof grid.dataset.defaultfilter !== 'undefined'
      && grid.dataset.defaultfilter !== ''
    ) {
      iso.arrange({
        filter: grid.dataset.defaultfilter,
        sortBy: 'number'
      });
    }

    const initShow = 10;
    const container = $(grid);

    let counter = initShow;

    function loadMore(toShow) {
      // Remove hidden class from elements
      container.find('.hidden').removeClass('hidden');

      // Get filtered item elements
      const hiddenElems = iso.filteredItems.slice(toShow, iso.filteredItems.length).map(function (item) {
        return item.element;
      });

      // Hide elements
      $(hiddenElems).addClass('hidden');

      // Reposition grid items
      iso.layout();

      // Hide button if all items are visible
      const loadMore = $('#load-more');
      if (hiddenElems.length === 0) {
        loadMore.hide();
      } else {
        loadMore.show();
      }
    }

    loadMore(initShow);

    // Append load more button
    container.after('<button ' +
      'id="load-more" ' +
      'class="mt-10 md:mt-20 block mx-auto bg-gray text-sm hover:brightness-90 text-black transition duration-300 ease-in-out px-4 py-2 rounded-sm font-bold tracking-tight"' +
      '> View More </button>');

    const filterSelector = $('.filters');

    // When load more button clicked
    $('#load-more').click(function () {
      if (filterSelector.data('clicked')) {
        // When filter button clicked, set initial value for counter
        counter = initShow;
        filterSelector.data('clicked', false);
      }

      counter = counter + initShow;

      loadMore(counter);
    });

    //When scroll reaches bottom of the page click on #load-mre button
    $(window).on('scroll', function() {
      let scrollffset = $(window).scrollTop() + $(window).height()*5/2;
      if(scrollffset > $(document).height()) {
        $('#load-more').click();
      }
    });

    // Decode page attributes
    const defPageTitle    = decodeHTML($('#filterCategoriesWrap').data('deftitle') || '');
    const defPageDesc     = decodeHTML($('#filterCategoriesWrap').data('defdesc') || '');
    const defPageSEOTitle = decodeHTML($('#filterCategoriesWrap').data('defseotitle') || '');
    const defPageSEODesc  = decodeHTML($('#filterCategoriesWrap').data('defseodesc') || '');


    function updateSEOElements(
      pageTitle,
      pageDesc,
      pageSEOTitle,
      pageSEODesc
    ) {
      // Update page title and HTML description
      $('h1#projectsTitle').text(pageTitle); // Set plain text for the title
      $('div#projectsDescription').html(pageDesc); // Set decoded HTML for the description

      //console.log('Encoded desc:', button.attr('data-desc')); // Check encoded
      //console.log('Decoded desc:', decodeHTML(button.attr('data-desc'))); // Check decoded
      // Set page SEO title and SEO description
      if (pageSEOTitle) {
        document.title = pageSEOTitle;
        if (!$('meta[name="description"]').length) {
          $('head').append('<meta name="description" content="">');
        }
        $('meta[name="description"]').attr('content', pageSEODesc);
      }
    }

    // Filters

    // Store filter for each group
    let filters = {};

    filterSelector.on('click', '.button', function(event) {
      const button = $(event.currentTarget);

      let isActive = button.hasClass('active');

      // Get filter features
      const buttonGroup = button.parents('.button-group');
      const filterGroup = buttonGroup.attr('data-filter-group');
      const filterData  = button.attr('data-filter');
      const filterText  = button.text().trim();
      const activeFilterSelector = buttonGroup.find('.active-filter');


      // Remove active class from all buttons
      buttonGroup.find('.button').removeClass('active');

      if (isActive) {
        filters[filterGroup] = {};

        // Remove active filter
        activeFilterSelector.html('');
        activeFilterSelector.addClass('hidden').removeClass('flex');

        updateSEOElements(
          defPageTitle,
          defPageDesc,
          defPageSEOTitle,
          defPageSEODesc
        );
      } else {
        // Set active class
        button.addClass('active');

        // Set filter for group
        filters[filterGroup] = {
          'term_slug':filterData,
          'term_title':filterText
        };

        // Set active filter
        activeFilterSelector.html(`
          ${filterText}
          <span class="remove-filter">
            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M6.4 19L5 17.6l5.6-5.6L5 6.4L6.4 5l5.6 5.6L17.6 5L19 6.4L13.4 12l5.6 5.6l-1.4 1.4l-5.6-5.6z"/></svg>
          </span>
        `);
        activeFilterSelector.addClass('flex').removeClass('hidden');
        activeFilterSelector.find('.remove-filter').on('click', function() {
          button.click();
        });

        updateSEOElements(
          decodeHTML(button.attr('data-title') || ''),
          decodeHTML(button.attr('data-desc') || ''),
          decodeHTML(button.attr('data-seotitle') || ''),
          decodeHTML(button.attr('data-seodesc') || '')
        );

      }

      // Close all accordions
      filterSelector.find('ul').slideUp();

      // Combine filters
      const filterValue = concatValues(filters, 'term_slug');

      //console.log('tax_slug => filterGroup: ', filterGroup);
      //console.log('term_slug => filterData: ', filterData.replace('.', ''));
      //console.log('term_title => filterText: ', filterText);
      //console.log('filterValue: ', filterValue);
      //console.log('filters: ', filters);

      // Set filter for Isotope
      iso.arrange({ filter: filterValue });

      // Set clicked class
      filterSelector.data('clicked', true);


      loadMore(initShow);
      changeNavigationElements(filters);

      //console.log('filter cicked: ', button );

    });

    // Concatenate values from object
    function concatValues(
      obj,
      key = null
    ) {
      let value = '';
      for (const prop in obj) {
        //console.log('prop: ', prop);
        if(typeof obj[prop] === 'object') {
          if( key !== null) {
            value += concatValues(obj[prop][key]);
          } else {
            value += concatValues(obj[prop]);
          }
          continue;
        }
        value += obj[prop];
      }
      return value;
    }

    // Reset filters
    filterSelector.on('click', '.reset', function() {
      filters = {};

      // Remove active class from all buttons
      filterSelector.find('.button').removeClass('active');
      //Close all accordions
      filterSelector.find('ul').slideUp();

      // Reset Isotope
      iso.arrange({ filter: '' });

      // Hide all active filters
      filterSelector.find('.active-filter').html('').addClass('hidden').removeClass('flex');

      loadMore(initShow);
      changeNavigationElements(filters);
    });

    //On click in one coloured fiter of the grid
    $('.grid-item-filter').on('click', function() {
      const dataFilter = $(this).data('filter');
      //scroll to #projectsFiltersTabs
      var $projectsTitle = $('#projectsTitle');
      // Check if the element exists
      if ($projectsTitle.length) {
          $('html, body').animate({
            scrollTop: $projectsTitle.offset().top
        }, 'smooth');
      } else {
        $('html, body').animate({ scrollTop: 0 }, 'slow');
      }
      filterSelector.find(`[data-filter="${dataFilter}"]`).click();
    });

    // Check if there are values in the URL
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.forEach((value, key) => {
      if (filterSelector.find(`[data-filter-group="${key}"] ul`).length) {
        setTimeout(function() {
          filterSelector.find(`[data-filter-group="${key}"] ul`).slideToggle();
        }, 200);
      }

      if (filterSelector.find(`[data-filter=".${value}"]`).length) {
        filterSelector.find(`[data-filter=".${value}"]`).click();
      }
    });

    // Check slug after /projects/ in URL
    const url = new URL(window.location.href);
    const category = url.pathname.split('/')[2] ?? null;
    if (category) {
      filterSelector.find(`[data-filter=".${category}"]`).click();
    }
  }

  function loadTaxonomyDropdownEvent($) {
    const dropdownLabel = $('.taxonomy-label');

    if (!dropdownLabel.length) {
      return;
    }

    dropdownLabel.on('click', function() {
      $(this).next().slideToggle();
    });
  }

  function decodeHTML(html) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, "text/html");
    return doc.body.textContent || '';
  }

/**
 * Update URL dynamically with the selected taxonomy term
 *
 * @param {object} filters
 *
 * @return {void}
 *
 */
  function changeNavigationElements(
    filters
  ) {

    // Remove everything in window.location.href after /projects/
    let baseURL     = window.location.href.replace(/(\/projects\/).*/, '$1');
    let nextPath    = '';
    let term_title  = '';
    const nextState = { additionalInformation: 'Updated the URL with JS' };

    for (const tax_slug in filters) {
      //console.log('prop: ', prop);
      if(typeof filters[tax_slug]['term_slug'] !== 'undefined'
        && filters[tax_slug]['term_slug']  !== '')
      {
        const term_slug = filters[tax_slug]['term_slug'].replace('.', '');
        term_title  += filters[tax_slug]['term_title']+ ' ';

        if(tax_slug === 'project_location') {
          baseURL += term_slug+'/';
        } else {
          let unionchar   = '?';
          if(nextPath.includes('?')) {
            unionchar   = '&';
          }
          nextPath += unionchar+tax_slug+'='+term_slug;
        }
      }
    }

    // This will create a new entry in the browser's history, without reloading, user can navigate using the back button
    //window.history.pushState(nextState, term_title, baseURL + nextPath);
    // This will replace the current entry in the browser's history, without reloading
    //window.history.replaceState(nextState, term_title, baseURL + nextPath);
    window.history.replaceState(
      nextState,
      term_title,
      baseURL + nextPath
    );
  }

  // Document ready
  document.addEventListener('DOMContentLoaded', () => {
    loadProjectsIsotope(jQuery);
    loadTaxonomyDropdownEvent(jQuery);
  });
}

export default projects;
