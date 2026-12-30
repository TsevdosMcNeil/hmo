/**
 * Internal dependencies
 */
import Emitter from 'tiny-emitter';

/**
 * VUE dependencies
 */
import { createApp } from 'vue';
import Example from './vuecomponents/Example.vue';
import MenuCollapse from './vuecomponents/MenuCollapse.js';
import simpleCollapse from './vuecomponents/simpleCollapse.js';
import BlogPosts from "./vuecomponents/BlogPosts.vue";
import filterCategories from './vuecomponents/filterCategories.js';
import filterTags from './vuecomponents/filterTags.js';
import filterClasses from './vuecomponents/filterClasses.js';
import sidebarFilters from './vuecomponents/sidebarFilters.js';
import Members from './vuecomponents/members.js';
import Training from './vuecomponents/training.js';
import CalculatorForm from './vuecomponents/CalculatorForm.vue';
import filterExpertise from './vuecomponents/filterExpertise.js';
import Partners from "./vuecomponents/Partners.vue";

/**
 * Custom modules
 */
import './modules/single-post.js';
import consoleHello from './modules/consoleHello';
import preloader from './modules/preloader';
import popup from './modules/popup';
import tinyslider from './modules/tinyslider';
import projects from "./modules/projects";
import scrollWayPoint from './modules/wayPoint';
import header from './modules/header.js';
import gifImage from './modules/gifImage.js';
import vimeoManager from './modules/vimeoManager.js';

//consoleHello('VUE Main loaded')

export var emitter = new Emitter();

/**
 * Same behaviour as Bud's dom-ready: runs on the next animation frame, so the
 * CDG modules at the bottom of this file start before the Vue components mount.
 */
const domReady = (onReady) => {
  window.requestAnimationFrame(async function check() {
    document.body ? await onReady() : window.requestAnimationFrame(check);
  });
};

/**
 * Application entrypoint
 */
domReady(async () => {
  //consoleHello('DOMContentLoaded')

  /**
   * VUE Components
   */
  if (document.getElementById("vueExample")) {
    const app = createApp(Example);
    app.mount('#vueExample');
  }
  if (document.getElementById("mainMenu")) {
    const app = createApp(MenuCollapse);
    app.mount('#mainMenu');
  }
  if (document.getElementById("blogPosts")) {
    const app = createApp(BlogPosts);
    app.mount('#blogPosts');
  }
  if (document.getElementById("filterCategories")) {
    const app = createApp(filterCategories);
    app.mount('#filterCategories');
  }
  if (document.getElementById("filterTags")) {
    const app = createApp(filterTags);
    app.mount('#filterTags');
  }
  if (document.getElementById("filterClasses")) {
    const app = createApp(filterClasses);
    app.mount('#filterClasses');
  }
  if (document.getElementById("sidebarFilters")) {
    const app = createApp(sidebarFilters);
    app.mount('#sidebarFilters');
  }
  if (document.getElementById("members")) {
    const app = createApp(Members);
    app.mount('#members');
  }
  if (document.getElementById("training")) {
    const app = createApp(Training);
    app.mount('#training');
  }
  if (document.getElementById("simpleCollapse")) {
    const app = createApp(simpleCollapse);
    app.mount('#simpleCollapse');
  }
  if (document.getElementsByClassName('calculator-form-app').length > 0) {
    // Mount the calculator form
    const forms = document.getElementsByClassName('calculator-form-app');
    [].forEach.call(forms, function(form) {
      const app = createApp(CalculatorForm, { ...form.dataset });
      app.mount(form);
    });
  }
  if (document.getElementById("partners")) {
    const app = createApp(Partners);
    app.mount('#partners');
  }
  if (document.getElementById("filterExpertise")) {
    const app = createApp(filterExpertise);
    app.mount('#filterExpertise');
  }
});

/**
 * Custom Modules
 */
const CDG = {
  onreadyFunctions: function() {
    //consoleHello('CDG is ready');
    preloader();
    //popup(); <- hold the pop-up cookie for now
    tinyslider();
    scrollWayPoint();
    projects();
    header();
    gifImage();
    vimeoManager();

    window.addEventListener("resize", function(){
      //consoleHello('window has resized');
      if(window.innerWidth < 768){
        //consoleHello('narrow');
      }
      else{
        //consoleHello('wide');
      }
    });
  },

  onloadFunctions: function() {
    //consoleHello('CDG is loaded');
  }
};

CDG.onreadyFunctions();

window.onload = function(event) {
  CDG.onloadFunctions();
};
