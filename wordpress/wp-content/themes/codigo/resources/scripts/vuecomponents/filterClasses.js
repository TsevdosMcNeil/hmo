import { emitter } from '../app.js';

export default {
  data() {
    return {
      filteredClass: null,
    }
  },
  mounted() {
    emitter.on('fireFilterReset', () => {
      this.filteredClass = null;
    });
    emitter.on("firePostClass", (postclass) => {
      this.filteredClass = (this.filteredClass === postclass) ? null : postclass;
    });
  },
  methods: {
    filterClass(itemclass) {
      this.filteredClass = (this.filteredClass === itemclass) ? null : itemclass;
      emitter.emit('fireFilterClass', this.filteredClass);
    }
  },
}
