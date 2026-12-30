<template>
  <div class="calculator-form__images md:mb-3 hidden lg:flex items-end lg:col-span-2">
    <img
      v-show="!calculated"
      :src="defaultImage"
      alt="Calculator Image"
      class="calculator-form__image lg:ml-auto lg:mr-0 mx-auto"
    >
    <img
      v-show="calculated"
      :src="resultImage"
      alt="Calculator Result Image"
      class="calculator-form__image lg:ml-auto lg:mr-0 mx-auto"
    >
  </div>
</template>

<script>
export default {
  props: {
    defaultImage: {
      type: String,
      required: true,
    },
    resultImage: {
      type: String,
      required: true,
    },
    calculated: {
      type: Boolean,
      required: true,
    },
  },
};
</script>
