// https://github.com/ganlanyuan/tiny-slider'
import {tns} from 'tiny-slider/src/tiny-slider.js';
import consoleHello from './consoleHello';

const tinyslider = () => {
  //consoleHello('Tiny Slider loaded');

  function listOfCarousels(wrapperCarousels) {
    Array.from(wrapperCarousels).forEach((wrapperCarousel) => {
      const carousel = wrapperCarousel.querySelector('.tiny-carousel');

      let carItems = 1;
      if (carousel.dataset.items) {
        carItems = carousel.dataset.items;
      }

      let carAutoplay = false;
      if (carousel.dataset.autoplay) {
        carAutoplay = carousel.dataset.autoplay;
      }

      let carNavigation = false;
      if (carousel.dataset.navigation) {
        carNavigation = carousel.dataset.navigation;
      }

      let carMode = 'carousel'; //"carousel" | "gallery"
      if (carousel.dataset.transition) {
        carMode = carousel.dataset.transition;
      }

      let slider = tns({
        container: carousel,
        items: 1,
        responsive: {
          1024: {
            items: carItems
          }
        },
        slideBy: 'page',
        mode: carMode,
        autoplay: carAutoplay,
        controls: false,
        nav: carNavigation,
        navPosition: 'bottom',
        mouseDrag: true,
        autoplayButtonOutput: false,
        speed: 1500,
        autoplayTimeout: 3000,
      });

      let nextButton = null;
      let prevButton = null;
      if (wrapperCarousel.querySelector('.next-button')) {
        nextButton = wrapperCarousel.querySelector('.next-button');
        prevButton = wrapperCarousel.querySelector('.prev-button');
      }

      if (nextButton) {
        nextButton.onclick = function () {
          slider.goTo('next');
        };
      }
      if (prevButton) {
        prevButton.onclick = function () {
          slider.goTo('prev');
        };
      }
    });
    return null;
  }

  function listOfSmoothCarousels(smoothCarousels) {
    Array.from(smoothCarousels).forEach((smoothCarousel) => {
      const carousel = smoothCarousel.querySelector('.tiny-carousel');

      let direction = 'forward';
      if (carousel.dataset.direction) {
        direction = carousel.dataset.direction;
      }

      let speed = 6000;
      if (carousel.dataset.speed) {
        speed = carousel.dataset.speed;
      }

      tns({
        container: carousel,
        items: 4,
        loop: true,
        autoplay: true,
        autoplayHoverPause: true,
        autoplayButtonOutput: false,
        autoplayDirection: direction,
        controls: false,
        nav: false,
        speed: speed,
        autoplayTimeout: 0,
        preventActionWhenRunning: true,
        mouseDrag: false,
        gutter: 20,
        responsive: {
          0: {
            items: 1,
          },
          500: {
            items: 2,
          },
          768: {
            items: 3,
          },
          1024: {
            items: 4,
          },
        }
      });
    });
  }

  const wrapperCarousels = document.getElementsByClassName('wrapper-carousel');
  const smoothCarousels = document.getElementsByClassName('smooth-carousel');

  if (wrapperCarousels.length > 0 || smoothCarousels.length > 0) {
    const cssId = 'tinyCss';  // Load Css only once.
    if (!document.getElementById(cssId)) {
      const head = document.getElementsByTagName('head')[0];
      const link = document.createElement('link');
      link.id = cssId;
      link.rel = 'stylesheet';
      link.type = 'text/css';
      link.href = 'https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css';
      link.media = 'all';
      head.appendChild(link);
    }

    if (wrapperCarousels.length > 0) {
      listOfCarousels(wrapperCarousels);
    }

    if (smoothCarousels.length > 0) {
      listOfSmoothCarousels(smoothCarousels);
    }
  }
}

export default tinyslider;
