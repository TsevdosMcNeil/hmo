import { emitter } from '../app.js';

export default {
  data() {
    return {
      filteredTag: null,
    }
  },
  mounted() {
    emitter.on('fireFilterReset', () => {
      this.filteredTag = null;
    });
  },
  methods: {
    filterTag(tag) {
      this.filteredTag = (this.filteredTag === tag) ? null : tag;
      emitter.emit('fireFilterTag', this.filteredTag);
    }
  },
}
