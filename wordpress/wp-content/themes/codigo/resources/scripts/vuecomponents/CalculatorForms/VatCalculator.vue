<template>
  <div class="vat-calculator">
    <div class="wpcf7-form">
      <p> <label class="mb-1 block">Amount </label>
        <span class="wpcf7-form-control-wrap" data-prefix="£">
          <input
            class="wpcf7-form-control wpcf7-number"
            placeholder="Insert Amount"
            type="text"
            :value="stringNumber(amount)"
            @input="formatNumber($event, 'amount')"
          >
        </span>
      </p>
      <p> <label class="mb-1 block">Select VAT type </label>
        <span class="wpcf7-form-control-wrap">
          <select
            class="wpcf7-form-control wpcf7-select"
            v-model="vatSelected"
          >
            <option v-for="vatOption in vatOptions" :value="vatOption.value">
              {{ vatOption.label }}
            </option>
          </select>
        </span>
      </p>
      <p>
        <span class="wpcf7-form-control-wrap custom-radios">
          <label>
            <input
              class="wpcf7-form-control wpcf7-radio"
              type="radio"
              value="include"
              v-model="includedVat"
            >
            <span>Add VAT</span>
          </label>

          <label>
            <input
              class="wpcf7-form-control wpcf7-radio"
              type="radio"
              value="exclude"
              v-model="includedVat"
            >
            <span>Exclude VAT</span>
          </label>

          <label>
            <input
              class="wpcf7-form-control wpcf7-radio"
              type="radio"
              value="extract"
              v-model="includedVat"
            >
            <span>Extract VAT</span>
          </label>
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
      amount: null,
      includedVat: 'include',
      vatSelected: 20,
      vatOptions: [
        {
          value: 20,
          label: '20% Standard',
        },
        {
          value: 5,
          label: '5% HMO',
        },
        {
          value: 0,
          label: '0% New Built',
        },
      ],
      totalLabel: '',
      totalAmount: null,
    };
  },
  methods: {
    calculate() {
      if (this.amount === null) {
        return;
      }


      if(this.includedVat === 'include') {
       this.totalAmount = this.amount * ( 1 +  (this.vatSelected / 100) );
       this.totalLabel = 'Included';
      }

      if(this.includedVat === 'exclude') {
       this.totalAmount = (this.amount * 100) / (100 + this.vatSelected);
       this.totalLabel = 'Excluded';
      }

      if(this.includedVat === 'extract') {
        this.totalAmount = this.amount *  (1 - ( 100 / (100 + this.vatSelected)) );
        this.totalLabel = 'Extracted';
      }

      this.$emit('calculated', [
        { name: `VAT ${this.totalLabel}`, value: this.totalAmount },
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
  computed: {
    isVatIncluded() {
      if (this.includedVat === 'include') {
        return 1;
      }
      return 0;
    },
  },
};
</script>

<style scoped lang="scss">
label {
  font-size: 16px;
}
.wpcf7-select {
  padding-left: 15px;
}
.custom-radios {
  span {
    font-size: 20px;
  }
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
