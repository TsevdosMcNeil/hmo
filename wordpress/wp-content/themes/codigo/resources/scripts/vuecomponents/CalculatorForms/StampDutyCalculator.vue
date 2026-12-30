<template>
  <div class="vat-calculator">
    <div class="wpcf7-form">
      <p> <label class="mb-1 block">Purchase Price </label>
        <span class="wpcf7-form-control-wrap" data-prefix="£">
          <input
            class="wpcf7-form-control wpcf7-number"
            placeholder="Insert Purchase Price"
            type="text"
            :value="stringNumber(purchasePrice)"
            @input="formatNumber($event, 'purchasePrice')"
          >
        </span>
      </p>
      <p>
         <label class="mb-1 block">Select Purchase Type </label>
        <span class="wpcf7-form-control-wrap">
          <select
            class="wpcf7-form-control wpcf7-select"
            v-model="optionSelected"
          >
            <option v-for="option in options" :value="option.value">
              {{ option.label }}
            </option>
          </select>
        </span>
      </p>
      <p>
        <input class="!text-3xl
            wpcf7-form-control
            wpcf7-submit
            has-spinner"
          type="submit"
          value="Calculate"
          @click="calculate"
        >
      </p>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      purchasePrice: null,
      optionSelected: 'firstTimeBuyer',
      options: [
        {
          value: 'firstTimeBuyer',
          label: 'First Time Buyer / Moving Home',
        },
        {
          value: 'additionalProperty',
          label: 'Additional Property',
        },
      ],
      stampDutyRates: {
        firstTimeBuyer: [
          { threshold: 1500000, rate: 12 },
          { threshold: 925000, rate: 10 },
          { threshold: 250000, rate: 5 },
          { threshold: 40000, rate: 0 },
          { threshold: 0, rate: 0 }
        ],
        additionalProperty: [
          { threshold: 1500000, rate: 15 },
          { threshold: 925000, rate: 13 },
          { threshold: 250000, rate: 8 },
          { threshold: 40000, rate: 3 },
          { threshold: 0, rate: 3 }
        ],
      },
      totalStampDuty: null,
    };
  },
  methods: {
    calculate() {
      if (this.purchasePrice === null) {
        return;
      }

      const rates = this.stampDutyRates[this.optionSelected];

      let price = this.purchasePrice;
      let duty = 0;
      for (let i = 0; i < rates.length; i++) {
        const band = rates[i];

        if (price > band.threshold) {
          duty += (price - band.threshold) * (band.rate / 100);
          price = band.threshold;  // Adjust the price to the current threshold for the next band
        }
      }

      this.totalStampDuty = duty;

      this.$emit('calculated', [
        { name: 'Stamp Duty', value: this.totalStampDuty },
      ]);
    },
    stringNumber(value) {
      // Formats any number value with commas
      if (value === null || value === '') {
        return '';
      }
      return value.toLocaleString('en-UK', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
      });
    },
    formatNumber(event, field) {
      // Updates raw value and re-applies formatting for the given field
      const rawValue = event.target.value.replace(/,/g, ''); // Remove commas
      const numericValue = parseFloat(rawValue); // Parse as number

      // Update the respective field in data
      this[field] = isNaN(numericValue) ? null : numericValue;

      // Update the input field to string number value
      event.target.value = this.stringNumber(this[field]);
    },
  },
};
</script>

<style scoped lang="scss">
label {
  font-size: 16px;
}
.calculator-results {
  margin-top: 30px;

  &__title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 15px;
  }

  &__item {
    font-size: 20px;
    margin-bottom: 10px;

    span {
      display: block;
    }
  }

  .format-number {
    font-weight: bold;
  }
}
</style>
