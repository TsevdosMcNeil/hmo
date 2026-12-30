import { emitter } from '../app.js';

export default {
  data() {
    return {
      filteredCategory: null,
    }
  },
  mounted() {
    // Check URL for category (/partners/?expertise=<category>)
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('expertise');

    if (category) {
      this.filteredCategory = category;
      emitter.emit('fireFilterCategory', this.filteredCategory);
    }
  },
  methods: {
    filterCategory(category) {
      if (this.filteredCategory === category) {
        this.resetFilters();
        return;
      }

      this.filteredCategory = category;

      // Change URL without reload
      const url = new URL(window.location.href);
      url.searchParams.set('expertise', this.filteredCategory);
      window.history.replaceState({}, '', url);
      emitter.emit('fireFilterCategory', this.filteredCategory);
    },
    resetFilters() {
      this.filteredCategory = null;

      // Change URL without reload
      const url = new URL(window.location.href);
      url.pathname = `/partners/`;
      url.searchParams.delete('expertise');
      window.history.replaceState({}, '', url);
      emitter.emit('fireFilterReset');
    },
  },
}
