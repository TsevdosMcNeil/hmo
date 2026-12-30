<template>
  <div class="calculator-form">
    <div
      v-if="style === 'detailed_calc'"
      class="grid lg:grid-cols-2 gap-4 md:gap-10"
    >
      <div class="calculator-form__data flex flex-col justify-between">
        <div class="calculator-form__info">
          <h2 class="calculator-form__title">{{ title }}</h2>
          <p class="calculator-form__description">
            {{ description }}
          </p>
        </div>

        <component
          :is="type"
          @calculated="onCalculated"
        />
      </div>

      <div class="calculator-form__images hidd md:mb-10 flex items-end">
        <img
          v-show="results.length === 0"
          :src="defaultImage"
          alt="Calculator Image"
          class="calculator-form__image lg:ml-auto lg:mr-0 mx-auto"
        >
        <img
          v-show="results.length"
          :src="resultImage"
          alt="Calculator Result Image"
          class="calculator-form__image lg:ml-auto lg:mr-0 mx-auto"
        >
      </div>
    </div>

    <div v-else >
      <component
        :is="type"
        :background="background"
        :title="title"
        :description="description"
        :defaultImage="defaultImage"
        :resultImage="resultImage"
        :showArrow="showArrow"
        :arrowText="arrowText"
        @calculated="onCalculated"
      />
    </div>

    <div
      v-if="results.length"
      class="grid lg:grid-cols-2 gap-4 mt-4"
    >
      <div
        v-for="(result, index) in results" :key="index"
        :class="result.label ? 'lg:pt-10 3xl:pt-14 lg:relative' :''"
      >
        <h3 v-if="result.label && index%2 === 0"
          class="calculator-form__result-label lg:absolute top-2 left-0 !mb-4"
        >{{ result.label }}</h3>
        <div
          class="calculator-form__result rounded"
          :class="result.background || 'bg-yellow'"
        >

          <p class="calculator-form__result-value font-bold">£{{ stringNumber(result.value) }}</p>
          <p class="calculator-form__result-name mb-0">{{ result.name }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import MortgageCalculator from './CalculatorForms/MortgageCalculator.vue';
import VatCalculator from './CalculatorForms/VatCalculator.vue';
import StampDutyCalculator from './CalculatorForms/StampDutyCalculator.vue';
import DealAnalyzer from './CalculatorForms/DealAnalyzer.vue';

export default {
  props: {
    type: {
      type: String,
      required: true,
    },
    style: {
      type: String,
      required: true,
    },
    title: {
      type: String,
      required: true,
    },
    description: {
      type: String,
      required: true,
    },
    defaultImage: {
      type: String,
      required: true,
    },
    resultImage: {
      type: String,
      required: true,
    },
    background: {
      type: String,
      required: false,
    },
    showArrow: {
      type: Boolean,
      required: false,
      default: false,
    },
    arrowText: {
      type: String,
      required: false,
      default: ''
    },
  },
  data() {
    return {
      results: [],
    }
  },
  components: {
    MortgageCalculator,
    VatCalculator,
    StampDutyCalculator,
    DealAnalyzer,
  },
  methods: {
    onCalculated(data) {
      this.results = data;
    },
    stringNumber(value) {
      // Formats any number value with commas
      value = parseFloat(value).toFixed(2); // Ensure two decimal places
      if (value === null || value === '') {
        return '';
      }
      return parseFloat(value).toLocaleString('en-US', {
        minimumFractionDigits: 2, // Retain two decimal places
        maximumFractionDigits: 2, // Retain two decimal places
      });
    },
  },
};
</script>

<style lang="scss">
.calculator-form {
  &__info {
    @apply lg:text-2xl;
    margin-bottom: 2rem;
    max-width: 450px;

    @media (min-width: theme("screens.lg")) {
      margin-bottom: 4rem;
    }
  }

  &__title {
    @apply text-2xl md:text-3xl 2xl:text-4xl 3xl:text-5xl;
    @apply lg:leading-none;
    word-break: keep-all;
    overflow-wrap: normal;
    margin-bottom: 1rem !important;
  }

  &__result {
    padding: 1rem;

    &-value {
      @apply text-xl md:text-2xl lg:text-4xl;
      @apply lg:leading-none;
      margin-bottom: 1.25rem;
    }

    &-name {
      @apply text-sm;
      @apply lg:leading-none;
    }
  }

  &__image {
    object-fit: contain !important;
    width: auto;
    max-height: 300px;

    @media (min-width: theme("screens.lg")) {
      max-height: 640px;
    }
  }
}
</style>
