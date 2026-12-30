<template>
  <div class="mortgage-calculator">
    <div class="wpcf7-form">
      <p> <label class="mb-1 block">Home Value </label>
        <span class="wpcf7-form-control-wrap" data-prefix="£">
          <input
            class="wpcf7-form-control wpcf7-number"
            type="text"
            :value="stringNumber(homeValue)"
            @input="formatNumber($event, 'homeValue')"
            placeholder="Insert Home Value"
          >
        </span>
      </p>
      <p> <label class="mb-1 block">Down Payment </label>
        <span class="wpcf7-form-control-wrap"
          :data-prefix="downPaymentType === 'percentage' ? '%' : '£'">
          <input
            class="wpcf7-form-control wpcf7-number"
            placeholder="Insert Down Payment"
            type="text"
            :value="stringNumber(downPayment)"
            @input="formatNumber($event, 'downPayment')"
          >
        </span>
        <span class="wpcf7-form-control-wrap custom-radios">
          <label>
            <input
              class="wpcf7-form-control wpcf7-radio"
              type="radio"
              value="percentage"
              v-model="downPaymentType"
            >
            <span>%</span>
          </label>

          <label>
            <input
              class="wpcf7-form-control wpcf7-radio"
              type="radio"
              value="amount"
              v-model="downPaymentType"
            >
            <span>£</span>
          </label>
        </span>
      </p>
      <p>
         <label class="mb-1 block">Loaned Amount </label>
        <span class="wpcf7-form-control-wrap" data-prefix="£">
          <input
            class="wpcf7-form-control wpcf7-number"
            placeholder="Insert Loaned Amount"
            disabled
            type="text"
            :value="stringNumber(loanedAmount)"
          >
        </span>
      </p>
      <p>
         <label class="mb-1 block">Annual Interest Rate </label>
        <span class="wpcf7-form-control-wrap"
          data-prefix="%"
        >
          <input
            class="wpcf7-form-control wpcf7-number"
            placeholder="Insert Annual Interest Rate"
            type="number"
            v-model="interestRate"
          >
        </span>
      </p>
      <p>
         <label class="mb-1 block">Repayment period ( Years ) </label>
        <span class="wpcf7-form-control-wrap">
          <input
            class="wpcf7-form-control wpcf7-number"
            placeholder="Insert Repayment period ( Years )"
            type="number"
            v-model="repaymentPeriod"
          >
        </span>
      </p>
      <p>
        <input class="!text-3xl
          wpcf7-form-control
          wpcf7-submit
          has-spinner"
          type="submit"
          value="Calculate"
          @click="calculate">
      </p>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      homeValue: null,
      downPayment: null,
      downPaymentType: 'percentage',
      interestRate: null,
      repaymentPeriod: null,

      monthlyPayment: null,
      interestsOnly: null,
    };
  },
  methods: {
    calculate() {
      if (  this.homeValue !== null
        && this.downPayment !== null
        && this.interestRate !== null
        && this.repaymentPeriod !== null
      ) {
        const loanedAmount        = this.loanedAmount;
        const monthlyInterestRate = this.interestRate / 100 / 12;
        const numberOfPayments    = this.repaymentPeriod * 12;

        this.interestMonthlyPayment = loanedAmount * monthlyInterestRate;

        this.monthlyPayment = this.interestMonthlyPayment * (( Math.pow(1 + monthlyInterestRate, numberOfPayments)) / (Math.pow(1 + monthlyInterestRate, numberOfPayments) - 1));
        this.totalPayment  = this.monthlyPayment * numberOfPayments;
        this.interestsOnly = this.totalPayment - loanedAmount;

        this.totalPayment = this.totalPayment.toFixed(2);
        this.monthlyPayment = this.monthlyPayment.toFixed(2);
        this.interestsOnly  = this.interestsOnly.toFixed(2);

        this.$emit('calculated', [
          {
            label: 'Full Repayment Mortgage',
            name: 'Monthly repayments',
            value: this.monthlyPayment
          },
          {
            label: 'Full Repayment Mortgage',
            name: 'Total Over Repayment Period',
            value: this.totalPayment,
            background: 'bg-pink'
          },
          {
            label: 'Interest Only Mortgage',
            name: 'Monthly repayments',
            value: this.interestMonthlyPayment
          },
          {
            label: 'Interest Only Mortgage',
            name: 'Total Interest Over Repayment Period',
            value: this.interestsOnly,
            background: 'bg-pink'
          },
        ]);
      } else {
        this.monthlyPayment = null;
        this.interestsOnly = null;
      }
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
    loanedAmount() {
      if (this.downPaymentType === 'percentage') {
       return this.homeValue - this.homeValue * (this.downPayment / 100);
      } else {
        return this.homeValue - this.downPayment;
      }
    }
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
