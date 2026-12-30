import consoleHello from './consoleHello';
import startCounter from "./counter";

// http://imakewebthings.com/waypoints/
// https://stackoverflow.com/questions/43282985/waypoint-npm-error-cant-resolve-waypoint
//waypoints comes with various flavours, after installing waypoints (yarn add waypoints)  if you look into /waypoints/lib/ folder you will see zepto|jquery|noframework.waypoints.js , you need to select which one suits you better.
import 'waypoints/lib/jquery.waypoints.min';


const scrollWayPoint = () => {
    (function($) {

      // FIX: Waypoints caches element positions at init time.
      // If the DOM hasn't fully laid out yet (web fonts, images, lazy-loaded blocks),
      // those cached offsets are wrong and triggers never fire — unless something like
      // a console.log accidentally delays execution long enough for layout to settle.
      //
      // The fix: wait for window 'load' (all resources including images/fonts done),
      // then give the browser one extra animation frame to finish layout,
      // and finally call Waypoint.refreshAll() to recalculate all offsets.

      function initWaypoints() {

        //Fade in sections
        $('body').find('.container.page-content > *:not(.noloadeffect), article.container .p-article__content > *:not(.noloadeffect), article.project .e-content > *:not(.noloadeffect)').each(function(){
          let section = $(this);
          section.waypoint(function(direction) {
            if (direction === 'down') {
                section.addClass("scroll-loaded");
            }
          }, {
              offset: '90%'
          });
        });

        //Trigger counters
        $('body').find('.wp-custom-block-number-counter').each(function(){
            let section = $(this);
            section.waypoint(function(direction) {
                if (direction === 'down') {
                  startCounter(section[0]);
                  this.destroy();
                }
            }, {
                offset: '80%'
            });
        });

        //Fixed Sidebar move up with footer
        var sidebar = $('.sidebar-menu'), triggerID = null, footerOffest = null;
        if(sidebar.length !== 0){
          triggerID = 'footer#footer';
          footerOffest = '15%';

          // For some reason, wayPoint does not work with footer#footer in single projects,
          // so for those cases we need to use this workaround.
          if($('body').hasClass('single-project')){
            triggerID = '#sidebarHelper';
            footerOffest = '70%';
          }
        }

        if(triggerID){
          $('body').find(triggerID).each(function(){

            let section = $(this);

            section.waypoint(function(direction) {
                if (direction === 'down') {
                  var initFilterTabs = sidebar.offset().top;
                  $(window).on('scroll.sidebarUp', function() {
                    sidebar.css({
                      top: initFilterTabs - $(window).scrollTop() + 'px',
                    });
                  });
                }
            }, {
                offset: footerOffest
            });

            section.waypoint(function(direction) {
              if (direction === 'up') {
                // Unbind the 'down' scroll handler before rebinding for 'up'
                $(window).off('scroll.sidebarUp');
                $(window).on('scroll', function() {
                  sidebar.css({
                    top: '0px',
                  });
                });
              }
            }, {
                offset: footerOffest
            });

          });
        }

        // Recalculate all waypoint offsets now that layout is fully settled.
        // This is the key fix: without this, any waypoints whose elements were
        // above the viewport on load will never fire as you scroll down.
        Waypoint.refreshAll();

        // Also trigger waypoints for elements that are already visible on load
        // (i.e. above the fold) so they don't stay hidden waiting for a scroll.
        $('body').find('.container.page-content > *:not(.noloadeffect), article.container .p-article__content > *:not(.noloadeffect), article.project .e-content > *:not(.noloadeffect)').each(function(){
          let section = $(this);
          let elementTop = section.offset().top;
          let viewportBottom = $(window).scrollTop() + $(window).height();
          if (elementTop < viewportBottom) {
            section.addClass("scroll-loaded");
          }
        });

      }

      // Wait for full page load (images, fonts, etc.) before initialising Waypoints.
      // 'load' fires after DOMContentLoaded and all sub-resources are ready.
      if (document.readyState === 'complete') {
        // Page already loaded (e.g. script runs late), go straight to init
        requestAnimationFrame(initWaypoints);
      } else {
        $(window).on('load', function() {
          // One rAF after 'load' ensures the browser has done a layout pass
          requestAnimationFrame(initWaypoints);
        });
      }

    })( jQuery );

}
export default scrollWayPoint;
