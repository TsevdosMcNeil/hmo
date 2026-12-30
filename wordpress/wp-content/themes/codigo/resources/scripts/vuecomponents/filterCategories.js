import { emitter } from '../app.js';

export default {
  data() {
    return {
      filteredCategory: null,
      subcategoryName: null,
      parentCategory: null,
    }
  },
  mounted() {
    // Check URL for category (/guides/<category>)
    const url = new URL(window.location.href);
    const category = url.pathname.split('/')[2] ?? null;

    if (category) {
      const categorySelected = document.querySelector(`[data-category="${category}"]`);

      this.filteredCategory = category;
      this.subcategoryName = categorySelected.text;
      this.parentCategory = categorySelected.dataset.parent;

      emitter.emit('fireFilterCategory', this.filteredCategory);
    }
  },
  methods: {
    filterCategory(category, subcategoryName = null, parentCategory = null) {
      this.subcategoryName = subcategoryName ?? null;
      this.parentCategory = parentCategory ?? null;

      if (this.filteredCategory === category) {
        this.resetFilters();
        return;
      }

      this.filteredCategory = category;

      // Change URL without reload
      const url = new URL(window.location.href);
      url.pathname = `/guides/${category}/`;
      window.history.pushState({}, '', url.href);
      emitter.emit('fireFilterCategory', this.filteredCategory);
    },
    resetFilters() {
      this.filteredCategory = null;
      this.subcategoryName = null;
      this.parentCategory = null;
      // Change URL without reload
      const url = new URL(window.location.href);
      url.pathname = `/guides/`;
      window.history.pushState({}, '', url.href);
      emitter.emit('fireFilterReset');
    },
  },
}
