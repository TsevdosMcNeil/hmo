jQuery(document).ready(function ($) {

  //console.log('single-post.js loaded');
  let lastScrollTop = 0;
  function sidebarPosition() {
    const sidebar = $('.p-sidebar');

    if (sidebar.length === 0) {
      return;
    }

    const article = $('.p-article');
    const header = $('header > nav');
    let nextArticle = $('.next-article');

    const isDesktop = $(window).outerWidth() > 1023;
    const isMobile = $(window).outerWidth() < 768;
    const hasNextArticle = nextArticle.length;
    const initArticle = article.offset().top;

    const currentScrollTop = $(window).scrollTop();
    const isScrollingDown = currentScrollTop > lastScrollTop;
    const isScrollingUp = currentScrollTop < lastScrollTop;

    // Update lastScrollTop
    lastScrollTop = currentScrollTop;

    let defaultTop = '20px';
    if (isScrollingDown) {
      //console.log('Scrolling down');
      defaultTop = '20px';
    } else if (isScrollingUp) {
      //console.log('Scrolling up');
      //When scrollig up, the main menu appears, so we need to adjust the top position
      defaultTop = '100px';
    }

    if ($(window).scrollTop() + 20 < initArticle) {
      sidebar.css({
        top: initArticle - $(window).scrollTop() + 'px',
      });
    } else {
      sidebar.css({
        top: defaultTop,
      });
    }
    /*
    $('.p-sidebar .button-arrow-up').css({
      position: $(window).scrollTop() > 300 ? 'fixed' : 'static',
      bottom: '20px',
    });
    */


    if (!hasNextArticle) {
      nextArticle = $('.prev-article');
    }

    if (nextArticle.offset().top - 70 < sidebar.offset().top + sidebar.outerHeight()) {
      const articlePositionInWindow = nextArticle.offset().top - $(window).scrollTop();
      sidebar.css({
        top: articlePositionInWindow - sidebar.outerHeight() - 80 + 'px',
      });
    }

    const sidebarWidth = sidebar.offset().left + sidebar.outerWidth();
    const containerLeftPosition = header.offset().left + 50;
    // Padding left article
    if (containerLeftPosition < sidebarWidth && isDesktop) {
      article.css({
        paddingLeft: sidebarWidth - containerLeftPosition + 75 + 'px',
      });
    } else {
      article.css({
        paddingLeft: isMobile ? '25px' : '50px',
      });
    }

    // Padding right article
    const articleWidth = article.offset().left + article.outerWidth();
    const nextArticleLeftPosition = nextArticle.offset().left;
    if (articleWidth > nextArticleLeftPosition && isDesktop && hasNextArticle) {
      article.css({
        paddingRight: articleWidth - nextArticleLeftPosition + 50 + 'px',
      });
    } else {
      article.css({
        paddingRight: isMobile ? '25px' : '50px',
      });
    }
  }

  $(window).on('resize scroll', function () {
    sidebarPosition();
  });

  setTimeout(() => {
    sidebarPosition();
  }, 100);

  const postTag = $('.single-post-tag');
  if (postTag.length) {
    postTag.click(function (e) {
      e.preventDefault();
      const tag = $(this).data('tag');
      const tagFilter = $('#tag-filter');

      tagFilter.val(tag);
      tagFilter.closest('form').submit();
    });
  }

  const postClass = $('.single-filters .class-filter');
  if (postClass.length) {
    postClass.on( "click", function (e) {
      e.preventDefault();
      const selectedClass = $(this).data('class');
      const classFilter = $('#classFilter');

      classFilter.val(selectedClass);
      classFilter.closest('form').submit();
    });
  }

  const guideJumpMenuItem = $('#guideJumpMenu > ul > li > a');
  guideJumpMenuItem.on('click', function() {
    $(this).parent().find('ul').slideToggle();
  });

  const toggleColour = $('#toggleColour  a');
  if (toggleColour.length) {
    toggleColour.on('click', function(e) {
      e.preventDefault();
      toggleColour.removeClass('border');
      $(this).addClass('border');
      const blogMode = $(this).data('blogmode');
      $('main#main').removeClass('dark-mode');
      $('main#main').removeClass('light-mode');
      $('main#main').addClass(blogMode);

      $('body').removeClass('navigation-dark');
      $('body').removeClass('navigation-light');
      if(blogMode === 'dark-mode') {
        $('body').addClass('navigation-light');
      } else {
        $('body').addClass('navigation-dark');
      }
    });
  }

  //On click on 'button-arrow-up"' scroll to top
  $('.p-sidebar .button-arrow-up').on('click', function() {
    $('html, body').animate({scrollTop: 0}, 800);
  });

});
