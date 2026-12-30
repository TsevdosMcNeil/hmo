export default {
  data() {
    return {
      mode: 'list',
    }
  },
  methods: {
    changeViewMode() {
      if (this.mode === 'list') {
        this.mode = 'grid';
      } else {
        this.mode = 'list';
      }
    },
  }
}
