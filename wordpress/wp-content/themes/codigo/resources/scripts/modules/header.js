const header = () => {

  function loadHeaderScroll($) {
    const displayWidth   = $(window).width();
    const displayHeight  = $(window).height();
    const $header        = $('header#mainMenu');
    const body           = $('body');
    const changeOnScroll = body.hasClass('single') ? false : true;

    const originalNavigationClass = body.hasClass('navigation-light') ? 'navigation-light' : 'navigation-dark';
    let headerOffset  = $header.position().top;
    let prevScrollpos = window.scrollY;

    if (originalNavigationClass === 'navigation-light') {
      headerOffset += $(window).height() - $header.height();
    }

    body.attr('data-navigation', originalNavigationClass);

    $(window).on('scroll', function() {
      if ($(window).scrollTop() > headerOffset) {
        $header.addClass('scroll-header');
        if(changeOnScroll) {
          body.removeClass(originalNavigationClass).addClass('navigation-dark');
        }
      } else {
        $header.removeClass('scroll-header');
        if(changeOnScroll) {
          body.removeClass('navigation-dark').addClass(originalNavigationClass);
        }
      }


      //Hide menu on scroll
      let vscroll = $(document).scrollTop();
      //console.log(vscroll);

      let scrollLimit = 100;
      if( displayWidth > 767 ) {
          scrollLimit = displayHeight;
      }

      let currentScrollPos = window.scrollY;
      if (vscroll >= 1) {
              if (prevScrollpos > currentScrollPos) {
              //document.getElementById("navbar").style.top = "0";
              body.addClass("scroll-up");
              body.removeClass("scroll-down");
              } else {
                  body.removeClass("scroll-up");
                  body.addClass("scroll-down");
              }
              prevScrollpos = currentScrollPos;
      } else {
          body.removeClass("scroll-up");
          body.removeClass("scroll-down");
      }


    });

    //Remove background onload
    if (window.scrollY === 0) {
      $header.removeClass('scroll-header');
    }

  }

  // Document ready
  document.addEventListener('DOMContentLoaded', () => {
    loadHeaderScroll(jQuery);
  });
}

export default header;
