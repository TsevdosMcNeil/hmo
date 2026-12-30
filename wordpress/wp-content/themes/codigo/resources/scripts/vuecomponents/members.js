export default {
  data() {
    return {
      search: '',
      modal: {
        title: '',
        description: '',
        image: '',
        position: ''
      }
    }
  },
  methods: {
    openModal(e) {
      document.querySelector('body').classList.add('overflow-hidden');

      let dataset = e.target.dataset;

      // Get parent of target
      if (dataset.title === undefined) {
        dataset = e.target.parentElement.dataset;
      }

      this.modal.title = dataset.title;
      this.modal.description = dataset.description;
      this.modal.image = dataset.image;
      this.modal.position = dataset.position

      this.$refs.modal.classList.remove('hidden');
    },
    closeModal() {
      document.querySelector('body').classList.remove('overflow-hidden');

      this.$refs.modal.classList.add('hidden');
    }
  }
}
