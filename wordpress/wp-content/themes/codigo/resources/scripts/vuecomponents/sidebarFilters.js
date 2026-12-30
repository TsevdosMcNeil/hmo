import { emitter } from '../app.js';

export default {
  data() {
    return {
      filteredTag: null,
      filteredCategory: null,
      isPositioned: false,
    }
  },
  mounted() {
    emitter.on('fireFilterReset', () => {
      this.filteredTag = null;
      this.setPosition(jQuery);
      this.slideUpAll()
    });
    emitter.on('fireFilterTag', (tag) => {
      this.filteredTag = tag;
      this.setPosition(jQuery);
    });
    emitter.on('postsLoaded', (posts) => {
      setTimeout(() => {
        this.setPosition(jQuery);
      }, 0);
    });

    this.setPosition(jQuery);
    this.bottomArrowEvent(jQuery);

    jQuery(window).on('scroll', () => this.setPosition(jQuery));
    jQuery(window).resize(() => this.setPosition(jQuery));

    // Check URL for the "tag" query parameter and simulate a click
    this.checkFilterInUrl(jQuery);
  },
  methods: {
    filterTag(tag) {
      // jQuery(`[data-tag="${tag}"]`)[0].click();
      emitter.emit('fireFilterTag', (this.filteredTag === tag) ? null : tag);
    },
    filterCategory(category) {
      jQuery(`[data-category="${category}"]`)[0].click();
      this.filteredCategory = this.filteredCategory === category ? null : category;
    },
    slideUpAll() {
      // Collapse all open accordions
      jQuery('.tags-accordion').slideUp({
        progress: () => this.setPosition(jQuery),
        complete: () => this.toggleBottomArrow(jQuery)
      });

      jQuery('.categories-accordion').slideUp({
        progress: () => this.setPosition(jQuery),
        complete: () => this.toggleBottomArrow(jQuery)
      });

      jQuery('ul[class*="category-accordion-"]').slideUp({
        progress: () => this.setPosition(jQuery),
        complete: () => this.toggleBottomArrow(jQuery)
      });
    },
    resetFilters() {
      jQuery('.reset-filters')[0].click();
    },
    toggleTagsAccordion() {
      jQuery('.tags-accordion').slideToggle({
        progress: () => this.setPosition(jQuery),
        complete: () => this.toggleBottomArrow(jQuery)
      });
    },
    toggleCategoriesAccordion() {
      jQuery('.categories-accordion').slideToggle({
        progress: () => this.setPosition(jQuery),
        complete: () => this.toggleBottomArrow(jQuery)
      });
    },
    toggleCategoryAccordion(category, subcategoriesCount = 0) {
      if (subcategoriesCount > 1) {
        jQuery(`.category-accordion-${category}`).slideToggle({
          progress: () => this.setPosition(jQuery),
          complete: () => this.toggleBottomArrow(jQuery)
        });
      } else {
        this.filterCategory(category);
      }
    },
    setPosition($) {
      const header = $('header > nav');
      const sidebar = $('#sidebarFilters');


      let $filterTabs = $('#filterClasses');
      let postList = $('.blog-posts');
      // postList = postList.find('> .grid').length > 0 ? postList.find('> .grid') : postList;

      const initFilterTabs = $filterTabs.offset().top;
      const initPostList   = postList.offset().top;
      const endPostList    = postList.offset().top + postList.outerHeight();
      const headerHeight   = header.outerHeight() + $('#app').offset().top;

      // Set the sidebar position based on $filterTabs position
      if ($(window).scrollTop() + 20 < initFilterTabs - headerHeight) {
        sidebar.css({
          top: initFilterTabs - $(window).scrollTop() + 'px',
        });
      } else {
        sidebar.css({
          top: headerHeight + 20 + 'px',
        });
      }

      // Set the sidebar position based on postList position
      /*
      if ($(window).scrollTop() + 20 < initPostList - headerHeight) {
        sidebar.css({
          top: initPostList - $(window).scrollTop() + 'px',
        });
      } else {
        sidebar.css({
          top: headerHeight + 20 + 'px',
        });
      }
      */

      let maxHeight = postList.outerHeight();
      if (maxHeight > $(window).height() - headerHeight - 40) {
        maxHeight = $(window).height() - headerHeight - 40;
      }

      sidebar.find('> .relative').css({
        maxHeight: maxHeight + 'px',
      });

      // If the sidebar is at the end of the post list, keep it at the bottom
      if (endPostList < sidebar.offset().top + sidebar.outerHeight()) {
        const positionInWindow = endPostList - $(window).scrollTop();
        sidebar.css({
          top: positionInWindow - sidebar.outerHeight() + 'px',
        });
      }

      this.toggleBottomArrow($);
    },
    toggleBottomArrow($) {
      const bottomArrow = $('.bottom-arrow');
      const sidebarFilters = $('#sidebarFilters').find('> .relative');

      if (Math.round(sidebarFilters[0].scrollHeight - sidebarFilters.scrollTop()) === Math.round(sidebarFilters.outerHeight())) {
        bottomArrow.hide();
      } else {
        bottomArrow.show();
      }
    },
    bottomArrowEvent($) {
      const bottomArrow = $('.bottom-arrow');
      const sidebarFilters = $('#sidebarFilters').find('> .relative');

      bottomArrow.on('mouseenter', () => {
        // Scroll sidebarFilters to the bottom
        sidebarFilters.animate({
          scrollTop: sidebarFilters[0].scrollHeight
        }, 1000);
      })

      sidebarFilters.on('scroll', () => {
        // Show/hide bottom arrow
        this.toggleBottomArrow($);

        // Change position of the bottom arrow to top based on the scroll top position
        bottomArrow.css({
          top: `calc(100% + ${sidebarFilters.scrollTop() - 40}px)`,
        });
      });
    },
    //Check the URL and click the sidebar filter
    checkFilterInUrl($) {
      const urlParams = new URLSearchParams(window.location.search);
      const filterTag = urlParams.get('tag');
      const filterClass = urlParams.get('class');
      if (filterTag) {
        if ($(`[data-tag="${filterTag}"]`).length > 0) {
          $(`.blog-posts`).css({
            opacity: 0
          });
          setTimeout(() => {
            //console.log('Tag found in URL:', tag);
            $(`[data-tag="${filterTag}"]`)[0].click();
            $(`.blog-posts`).css({
              opacity: 1
            });
          }, 2000);
        }
      }
      if (filterClass) {
        if ($(`[data-class="${filterClass}"]`).length > 0) {
          $(`.blog-posts`).css({
            opacity: 0
          });
          setTimeout(() => {
            //console.log('Tag found in URL:', tag);
            $(`[data-class="${filterClass}"]`)[0].click();
            $(`.blog-posts`).css({
              opacity: 1
            });
          }, 2000);
        }
      }
    }
  },
}
