<template>
  <div class="deal-analyzer">
    <div class="wpcf7-form">
      <div class="wp-block-cover
          is-style-wrapper
          has-black-color
          flex-col
          items-stretch
        "
        :style="`background-color: ${background};`"
      >
        <div class="grid lg:grid-cols-6 gap-4 md:gap-10">
          <div class="lg:col-span-4 wpcf7-section">
            <div class="construction-cost
              calculator-form__data
              flex flex-col
              justify-between
            ">
              <div class="calculator-form__info max-w-[400px]">
                <h2 class="calculator-form__title">{{ title }}</h2>
                <p class="calculator-form__description">
                  {{ description }}
                </p>
              </div>

              <div class="grid lg:grid-cols-2 gap-x-4">
                <div>
                  <h6 class="text-black
                    text-base
                    font-bold
                    mb-2
                  ">Construction Cost</h6>
                  <label class="mb-1 block">Internal Renovation Area (Total)</label>
                  <span class="wpcf7-form-control-wrap"
                    data-prefix="m²"
                  >
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Insert the renovation area"
                      type="text"
                      v-model="formatteDinternalRenovationArea"
                    >
                  </span>
                   <label class="mb-1 block">Internal Renovation Cost</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£/m²">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Insert the renovation cost"
                      type="text"
                      v-model="formatteDinternalRenovationCost"
                    >
                  </span>
                   <label class="mb-1 block">New Build Area (Total) </label>
                  <span class="wpcf7-form-control-wrap" data-prefix="m²">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Insert the new build area"
                      type="text"
                      v-model="formatteDnewBuildArea"
                    >
                  </span>
                   <label class="mb-1 block">New build Cost </label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£/m²">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Insert the cost of the new build"
                      type="text"
                      v-model="formatteDnewBuildCost"
                    >
                  </span>
                </div>
                <div class="flex flex-col">
                  <div>
                    <label class="text-sm font-bold font-black mt-7 mb-1 block">Total Construction Cost</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ typeTotalConstructionCost }}</span>
                    </span>
                  </div>
                  <label class="mb-1 block">VAT </label>
                  <span class="wpcf7-form-control-wrap" data-prefix="%">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Insert VAT"
                      type="text"
                      v-model="formatteDvat"
                    >
                  </span>
                  <div class="flex-1 flex flex-col justify-end">
                    <label class="text-sm font-bold font-black mb-2 block">Total Including VAT</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ typeTotalConstructionCostInclVat }}</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="total-cash-in pt-10" style="display:none">
              <div class="grid lg:grid-cols-2 gap-x-4">
              <div>
                <label class="mb-1 block">Purchase Price (assumed from estate agency)</label>
                <span class="wpcf7-form-control-wrap" data-prefix="£">
                  <input
                    class="wpcf7-form-control wpcf7-number"
                    placeholder="Insert price"
                    type="text"
                    v-model="formatteDpurchasePrice"
                  >
                </span>
                <div>
                  <label class="mb-1 block">Stamp Duty</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ typeStampDuty}}</span>
                  </span>
                </div>
                <label class="mb-1 block">Solicitor</label>
                <span class="wpcf7-form-control-wrap" data-prefix="£">
                  <input
                    class="wpcf7-form-control wpcf7-number"
                    placeholder="Insert solicitor fee"
                    type="text"
                    v-model="formatteDsolicitor"
                  >
                </span>
                <div>
                  <label class="mb-1 block">Construction Cost (Incl. VAT)</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ typeTotalConstructionCostInclVat }}</span>
                  </span>
                </div>
                <label class="mb-1 block">Consultants Fees  (Incl 20% VAT)</label>
                <span class="wpcf7-form-control-wrap" data-prefix="£">
                  <input
                    class="wpcf7-form-control wpcf7-number"
                    placeholder="Insert Consultants Fees"
                    type="text"
                    v-model="formatteDconsultantsFees"
                  >
                </span>
              </div>

              <div>
                <div>
                   <label class="mb-1 font-bold block">Total Amount borrowed</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ typeTotalAmountBorrowed }}</span>
                  </span>
                </div>
                <label class="mb-1 block">Interest Rate Type</label>
                <span class="wpcf7-form-control-wrap">
                  <select
                    class="wpcf7-form-control wpcf7-select"
                    autocomplete="off"
                    v-model="totalCashInData.interestRateType"
                  >
                    <option :value="null" selected disabled>Select Rate Type</option>
                    <option v-for="interestRateType in interestRateTypes"
                      :value="interestRateType.value"
                    >
                      {{ interestRateType.label }}
                    </option>
                  </select>
                </span>
                <div v-if="totalCashInData.interestRateType !== null" >
                  <div v-if="totalCashInData.interestRateType !== 'cash'" >
                    <label class="mb-1 block">Agreed Interest rate</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="%">
                      <input
                        class="wpcf7-form-control wpcf7-number"
                        placeholder="Insert rate"
                        type="number"
                        v-model="totalCashInData.interestRate"
                      >
                    </span>
                  </div>
                  <div v-if="totalCashInData.interestRateType === 'bridging_finance'">
                    <label class="mb-1 block">Borrowing period (months)</label>
                    <span class="wpcf7-form-control-wrap">
                      <input
                        class="wpcf7-form-control wpcf7-number"
                        placeholder="Insert months"
                        type="number"
                        v-model="totalCashInData.borrowingPeriod"
                      >
                    </span>
                  </div>
                </div>
                <div>
                  <label class="text-sm font-bold font-black mb-2 block">Finance Cost</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ typeFinanceCost }}</span>
                  </span>
                </div>
                <div>
                  <label class="text-sm font-bold font-black mb-2 block">Total Cash In</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ typeTotalCashInt }}</span>
                  </span>
                </div>
              </div>
            </div>
            </div>

            <div class="rental-income pt-10" style="display:none">
              <div class="grid lg:grid-cols-2 gap-x-4">
                <div>
                  <h6 class="text-sm text-black font-bold mb-2">Rental Income</h6>
                  <span class="wpcf7-form-control-wrap">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="En-Suite Bedrooms"
                      type="number"
                      v-model="rentalIncome.enSuiteBedrooms"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Rent achievable (per month)"
                      type="number"
                      v-model="rentalIncome.rentAchievablePerMonthSuite"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Regular Bedrooms "
                      type="number"
                      v-model="rentalIncome.regularBedrooms"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Rent achievable (per month)"
                      type="number"
                      v-model="rentalIncome.rentAchievablePerMonthRegular"
                    >
                  </span>
                </div>

                <div class="flex flex-col justify-between">
                  <div>
                    <label class="text-sm font-black mb-2 block">Total monthly Rent</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ totalMonthlyRent.toFixed(2) }}</span>
                    </span>
                  </div>
                  <div>
                    <label class="text-sm font-bold font-black mb-2 block">Total Annual rent</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ totalAnnualRent.toFixed(2) }}</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="gross-development pt-10" style="display:none">
              <div class="grid lg:grid-cols-2 gap-x-4">
                <div>
                  <h6 class="text-sm text-black font-bold mb-2">Gross Development Value</h6>
                  <span class="wpcf7-form-control-wrap">
                    <select
                      class="wpcf7-form-control wpcf7-select"
                      v-model="grossDevelopment.grossDevelopmentType"
                    >
                      <option v-for="grossDevelopmentType in grossDevelopmentTypes" :value="grossDevelopmentType.value" :disabled="grossDevelopmentType.disabled">
                        {{ grossDevelopmentType.label }}
                      </option>
                    </select>
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ grossDevelopmentValue.toFixed(2) }}</span>
                  </span>
                </div>

                <div>
                  <h6 class="text-sm text-black font-bold mb-2">Running costs</h6>
                  <span class="wpcf7-form-control-wrap" data-prefix="%">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Letting management"
                      type="number"
                      v-model="runningCosts.lettingManagement"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="%">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Repairs and maintainance"
                      type="number"
                      v-model="runningCosts.repairsAndMaintenance"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Annual Insurance"
                      type="number"
                      v-model="runningCosts.annualInsurance"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="%">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Void periods"
                      type="number"
                      v-model="runningCosts.voidPeriods"
                    >
                  </span>
                </div>
              </div>
            </div>

            <div class="monthly-expenses pt-10" style="display:none">
              <div class="grid lg:grid-cols-2 gap-x-4">
                <h6 class="text-sm text-black font-bold mb-3 lg:col-span-2">Monthly expenses</h6>
                <div>
                  <div>
                    <label class="text-sm font-black mb-2 block">Letting management</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ lettingManagement.toFixed(2) }}</span>
                    </span>
                  </div>
                  <div>
                    <label class="text-sm font-black mb-2 block">Repairs and maintenance</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ repairsAndMaintenance.toFixed(2) }}</span>
                    </span>
                  </div>
                  <div>
                    <label class="text-sm font-black mb-2 block">Monthly insurance</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ monthlyInsurance.toFixed(2) }}</span>
                    </span>
                  </div>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Energy bills (Gas, Electrics, Water)"
                      type="number"
                      v-model="monthlyExpenses.energyBills"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Council Tax"
                      type="number"
                      v-model="monthlyExpenses.councilTax"
                    >
                  </span>
                </div>

                <div class="flex flex-col">
                  <div>
                    <label class="text-sm font-black mb-2 block">Void periods</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ voidPeriods.toFixed(2) }}</span>
                    </span>
                  </div>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Internet"
                      type="number"
                      v-model="monthlyExpenses.internet"
                    >
                  </span>
                  <div class="flex-1 flex flex-col justify-end">
                    <label class="text-sm font-bold font-black mb-2 block">Total monthly costs</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ totalMonthlyCosts.toFixed(2) }}</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="re-mortgage pt-10" style="display:none">
              <div class="grid lg:grid-cols-2 gap-x-4">
                <div>
                  <h6 class="text-sm text-black font-bold mb-2">Re-Mortgage</h6>
                  <span class="wpcf7-form-control-wrap" data-prefix="%">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Leverage"
                      type="number"
                      v-model="reMortgage.leverage"
                    >
                  </span>
                  <div>
                    <label class="text-sm font-black mb-2 block">Loaned Amount</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ loanedAmount.toFixed(2) }}</span>
                    </span>
                  </div>
                  <span class="wpcf7-form-control-wrap" data-prefix="%">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Annual Interest Rate"
                      type="number"
                      v-model="reMortgage.annualInterestRate"
                    >
                  </span>
                  <span class="wpcf7-form-control-wrap">
                    <input
                      class="wpcf7-form-control wpcf7-number"
                      placeholder="Repayment period (Years)"
                      type="number"
                      v-model="reMortgage.repaymentPeriod"
                    >
                  </span>
                </div>

                <div>
                  <div>
                    <label class="text-sm font-bold font-black mb-2 block">Monthly repayments</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ monthlyRepaymentsFullRepaymentMortgage.toFixed(2) }}</span>
                    </span>
                  </div>
                  <div>
                    <label class="text-sm font-bold font-black mb-2 block">Monthly repayments (Interest Only)</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ monthlyRepaymentsInterestOnly.toFixed(2) }}</span>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="annual-net-profit pt-10" style="display:none">
              <div class="grid lg:grid-cols-2 gap-x-4">
                <div>
                  <div>
                    <label class="text-sm font-black mb-2 block">Gross monthly profit</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                      <span
                        disabled
                        class="wpcf7-form-control wpcf7-number"
                      >{{ grossMonthlyProfit.toFixed(2) }}</span>
                    </span>
                  </div>
                  <div>
                    <label class="text-sm font-bold font-black mb-2 block">Annual Net Profit After Tax (Corporation Tax)</label>
                    <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ annualNetProfitAfterTax.toFixed(2) }}</span>
                  </span>
                  </div>
                </div>

                <div>
                  <label class="text-sm font-black mb-2 block">Annual Gross profit</label>
                  <span class="wpcf7-form-control-wrap" data-prefix="£">
                    <span
                      disabled
                      class="wpcf7-form-control wpcf7-number"
                    >{{ annualGrossProfit.toFixed(2) }}</span>
                  </span>
                </div>
              </div>
            </div>
          </div>

          <DealAnalyzerCardImages
            :calculated="calculated"
            :resultImage="resultImage"
            :defaultImage="defaultImage"
          />
        </div>

        <div
          v-if="showArrow && arrowText"
          class="wp-block-column is-layout-flow wp-block-column-is-layout-flow mt-8 arrow-indicator"
        >
          <p class="has-text-align-center has-sm-font-size">
            {{ arrowText }}
          </p>
          <div class="mt-4 wp-block-buttons is-content-justification-center is-layout-flex wp-container-core-buttons-is-layout-5 wp-block-buttons-is-layout-flex">
            <div class="wp-block-button button-arrow-down">
              <a
                class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background has-link-color wp-element-button"
                style="border-radius:50%">
                →
              </a>
            </div>
          </div>
        </div>

        <div class="annual-net-profit" style="display:none">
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

          <div
            v-if="calculated && totals.stringCashLeftIn !== null && totals.annualROI !== null"
            class="grid lg:grid-cols-2 gap-4 mt-4"
          >
            <div class="calculator-form__result rounded bg-yellow">
              <p class="calculator-form__result-value font-bold">£{{ totals.stringCashLeftIn }}</p>
              <p class="calculator-form__result-name mb-0">Cash left in</p>
            </div>

            <div class="calculator-form__result rounded bg-pink">
              <p class="calculator-form__result-value font-bold">{{ totals.annualROI === 'NaN' ? '0' : totals.annualROI }}%</p>
              <p class="calculator-form__result-name mb-0">Annual ROI on cash left in</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import DealAnalyzerCardImages from './DealAnalyzerCardImages.vue';

const displayNextElement = (ele) => {
  (function($) {
    setTimeout(() => {
      $(ele).slideDown();
    }, 1000);
    setTimeout(() => {
      var scroll_to = $(ele).offset().top + ($(ele).height() - 600);
      $('html, body').animate({
        scrollTop: scroll_to
      }, 1000)

    }, 1500);

  })( jQuery );
}

export default {
  components: {
    DealAnalyzerCardImages
  },
  props: {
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
      calculated: false,
      stampDutyRates: [
        { threshold: 1500000, rate: 15 },
        { threshold: 925000, rate: 13 },
        { threshold: 250000, rate: 8 },
        { threshold: 40000, rate: 3 },
        { threshold: 0, rate: 3 }
      ],
      interestRateTypes: [
        {
          value: 'cash',
          label: 'Cash (0 Interest)',
        },
        {
          value: 'bridging_finance',
          label: 'Bridging Finance (Monthly Interest)',
        },
        {
          value: 'angel_finance',
          label: 'Angel Finance (Annual Interest)',
        }
      ],
      grossDevelopmentTypes: [
        {
          value: 1,
          label: 'Brick and mortar evaluation (TBC)',
          disabled: true,
        },
        {
          value: 13,
          label: 'Commercial Evaluation (x13)',
          disabled: false,
        }
      ],
      // Form data
      constructionCost: {
        internalRenovationArea: null,
        internalRenovationCost: null,
        newBuildArea: null,
        newBuildCost: null,
        vat: null,
        goToNextTriggered: false,
      },
      totalCashInData: {
        purchasePrice: null,
        solicitor: null,
        consultantsFees: null,
        interestRateType: null,
        interestRate: null,
        borrowingPeriod: null, // For bridging finance
        goToNextTriggered: false,
      },
      rentalIncome: {
        enSuiteBedrooms: null,
        rentAchievablePerMonthSuite: null,
        regularBedrooms: null,
        rentAchievablePerMonthRegular: null,
      },
      grossDevelopment: {
        grossDevelopmentType: 13,
      },
      runningCosts: {
        lettingManagement: null,
        repairsAndMaintenance: null,
        annualInsurance: null,
        voidPeriods: null,
      },
      monthlyExpenses: {
        energyBills: null,
        councilTax: null,
        internet: null,
      },
      reMortgage: {
        leverage: null,
        annualInterestRate: null,
        repaymentPeriod: null,
      },
      // Totals
      totals: {
        cashLeftIn:       null,
        stringCashLeftIn: null,
        annualROI:        null,
      }
    };
  },
  computed: {
    // Construction Cost
    formatteDinternalRenovationArea: {
      get() {
        // Format the number when reading the value
        return this.stringNumber(this.constructionCost.internalRenovationArea );
      },
      set(value) {
        this.constructionCost.internalRenovationArea = this.formatNumber(value);
      },
    },
    formatteDinternalRenovationCost: {
      get() {
        // Format the number when reading the value
        return this.stringNumber(this.constructionCost.internalRenovationCost);
      },
      set(value) {
        this.constructionCost.internalRenovationCost = this.formatNumber(value);
      },
    },
    formatteDnewBuildArea: {
      get() {
        // Format the number when reading the value
        return this.stringNumber(this.constructionCost.newBuildArea);
      },
      set(value) {
        this.constructionCost.newBuildArea = this.formatNumber(value);
      },
    },
    formatteDnewBuildCost: {
      get() {
        return this.stringNumber(this.constructionCost.newBuildCost);
      },
      set(value) {
        this.constructionCost.newBuildCost = this.formatNumber(value);
      },
    },
    formatteDvat: {
      get() {
        return this.stringNumber(this.constructionCost.vat);
      },
      set(value) {
        this.constructionCost.vat = this.formatNumber(value);
      },
    },
    totalConstructionCost() {
      // Prevent null values & ensure all values are set
      if (this.constructionCost.internalRenovationArea === null
          || this.constructionCost.internalRenovationCost === null
          || this.constructionCost.newBuildArea === null
          || this.constructionCost.newBuildCost === null
      ) {
        return 0;
      }

      return  (this.constructionCost.internalRenovationArea * this.constructionCost.internalRenovationCost ) +
       (this.constructionCost.newBuildArea * this.constructionCost.newBuildCost);
    },
    totalConstructionCostInclVat() {
      // Prevent null values & ensure all values are set
      if (this.constructionCost.vat === null) {
        return 0;
      }

      return this.totalConstructionCost + (this.totalConstructionCost * (this.constructionCost.vat / 100));
    },
    typeTotalConstructionCost() {
      // Prevent null values & ensure all values are set
      if (this.totalConstructionCost === 0) {
        return 0;
      }
      return this.totalConstructionCost.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },
    typeTotalConstructionCostInclVat() {

      if (this.totalConstructionCostInclVat === 0) {
        return 0;
      }

      if ( this.constructionCost.goToNextTriggered === false ) {
        displayNextElement('.total-cash-in');
        this.constructionCost.goToNextTriggered = true;
      }

      return this.totalConstructionCostInclVat.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },

    // Total Cash In
    formatteDpurchasePrice: {
      get() {
        // Format the number when reading the value
        return this.stringNumber(this.totalCashInData.purchasePrice );
      },
      set(value) {
        this.totalCashInData.purchasePrice = this.formatNumber(value);
      },
    },
    formatteDsolicitor: {
      get() {
        // Format the number when reading the value
        return this.stringNumber(this.totalCashInData.solicitor );
      },
      set(value) {
        this.totalCashInData.solicitor = this.formatNumber(value);
      },
    },
    formatteDconsultantsFees: {
      get() {
        // Format the number when reading the value
        return this.stringNumber(this.totalCashInData.consultantsFees );
      },
      set(value) {
        this.totalCashInData.consultantsFees = this.formatNumber(value);
      },
    },
    stampDuty() {
      // Prevent null values & ensure all values are set
      if (this.totalCashInData.purchasePrice === null) {
        return 0;
      }

      let price = this.totalCashInData.purchasePrice;
      let duty = 0;
      for (let i = 0; i < this.stampDutyRates.length; i++) {
        const band = this.stampDutyRates[i];

        if (price > band.threshold) {
          duty += (price - band.threshold) * (band.rate / 100);
          price = band.threshold;  // Adjust the price to the current threshold for the next band
        }
      }

      return duty;
    },
    totalAmountBorrowed() {
      // Prevent null values & ensure all values are set
      if (this.totalCashInData.purchasePrice === null || this.totalCashInData.solicitor === null || this.totalCashInData.consultantsFees === null) {
        return 0;
      }

      return this.totalCashInData.purchasePrice +
        this.stampDuty +
        this.totalCashInData.solicitor +
        this.totalConstructionCostInclVat +
        this.totalCashInData.consultantsFees;
    },
    financeCost() {
      // Prevent null values & ensure all values are set
      if (this.totalCashInData.interestRateType === null || this.totalCashInData.interestRate === null) {
        return 0;
      }

      const interestRate = this.totalCashInData.interestRateType === 'cash'
        ? 0
        : this.totalCashInData.interestRate / 100;

      // Bridging finance
      if (this.totalCashInData.interestRateType === 'bridging_finance') {
        return this.totalAmountBorrowed * interestRate * this.totalCashInData.borrowingPeriod;
      }

      // Angel finance & Cash
      return this.totalAmountBorrowed * interestRate;
    },
    totalCashIn() {
      const amount = this.totalAmountBorrowed + this.financeCost;
      return amount;
    },
    typeStampDuty() {
      // Prevent null values & ensure all values are set
      if (this.stampDuty === 0) {
        return 0;
      }
      return this.stampDuty.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },
    typeTotalAmountBorrowed() {
      if (this.totalAmountBorrowed === 0) {
        return 0;
      }
      return this.totalAmountBorrowed.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
      // Prevent null values & ensure all values are set
      if (this.totalCashInData.purchasePrice === null || this.totalCashInData.solicitor === null || this.totalCashInData.consultantsFees === null) {
        return 0;
      }

      return this.totalCashInData.purchasePrice +
        this.stampDuty +
        this.totalCashInData.solicitor +
        this.totalConstructionCostInclVat +
        this.totalCashInData.consultantsFees;
    },
    typeFinanceCost() {
      // Prevent null values & ensure all values are set
      if (this.financeCost === 0) {
        return 0;
      }
      return this.financeCost.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },
    typeTotalCashInt() {
      // Prevent null values & ensure all values are set
      if ( this.totalCashIn === 0
          || this.totalCashInData.interestRateType === null
      ) {
        return 0;
      }
      // The interest rate must be set if the type is different from 'cash'
      if ( this.totalCashInData.interestRateType !== 'cash'
          && this.totalCashInData.interestRate === null
      ) {
        return 0;
      }
      // The borrowing period must be set if the type is 'bridging_finance'
      if ( this.totalCashInData.interestRateType === 'bridging_finance'
          && this.totalCashInData.borrowingPeriod === null
      ) {
        return 0;
      }

      if ( this.totalCashInData.goToNextTriggered === false ) {
        displayNextElement('.rental-income');
        this.totalCashInData.goToNextTriggered = true;
      }

      return this.totalCashIn.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
    },

    //TO CONTINUE FROM HERE
    // Rental Income
    totalMonthlyRent() {
      // Prevent null values & ensure all values are set
      if (this.rentalIncome.enSuiteBedrooms === null || this.rentalIncome.rentAchievablePerMonthSuite === null ||
        this.rentalIncome.regularBedrooms === null || this.rentalIncome.rentAchievablePerMonthRegular === null) {
        return 0;
      }

      return this.rentalIncome.enSuiteBedrooms * this.rentalIncome.rentAchievablePerMonthSuite +
        this.rentalIncome.regularBedrooms * this.rentalIncome.rentAchievablePerMonthRegular;
    },
    totalAnnualRent() {
      const amount = this.totalMonthlyRent * 12;

      if (amount > 0) {
        displayNextElement('.gross-development');
      }

      return amount;
    },

    // Gross Development
    grossDevelopmentValue() {
      // Prevent null values & ensure all values are set
      if (this.grossDevelopment.grossDevelopmentType === null) {
        return 0;
      }

      if (this.runningCosts.voidPeriods !== null) {
        displayNextElement('.monthly-expenses');
      }

      return this.totalAnnualRent * this.grossDevelopment.grossDevelopmentType;
    },

    // Monthly Expenses
    lettingManagement() {
      // Prevent null values & ensure all values are set
      if (this.runningCosts.lettingManagement === null) {
        return 0;
      }

      return this.totalMonthlyRent * (this.runningCosts.lettingManagement / 100);
    },
    repairsAndMaintenance() {
      // Prevent null values & ensure all values are set
      if (this.runningCosts.repairsAndMaintenance === null) {
        return 0;
      }

      return this.totalMonthlyRent * (this.runningCosts.repairsAndMaintenance / 100);
    },
    monthlyInsurance() {
      // Prevent null values & ensure all values are set
      if (this.runningCosts.annualInsurance === null) {
        return 0;
      }

      return this.runningCosts.annualInsurance / 12;
    },
    voidPeriods() {
      // Prevent null values & ensure all values are set
      if (this.runningCosts.voidPeriods === null) {
        return 0;
      }

      return this.totalMonthlyRent * (this.runningCosts.voidPeriods / 100);
    },
    totalMonthlyCosts() {
      // Prevent null values & ensure all values are set
      if (this.monthlyExpenses.energyBills === null || this.monthlyExpenses.councilTax === null || this.monthlyExpenses.internet === null) {
        return 0;
      }

      const amount = this.lettingManagement +
        this.repairsAndMaintenance +
        this.monthlyInsurance +
        this.monthlyExpenses.energyBills +
        this.monthlyExpenses.councilTax +
        this.voidPeriods +
        this.monthlyExpenses.internet;

      if (amount > 0) {
        displayNextElement('.re-mortgage');
      }

      return amount;
    },

    // Re-Mortgage
    loanedAmount() {
      // Prevent null values & ensure all values are set
      if (this.reMortgage.leverage === null) {
        return 0;
      }

      return this.grossDevelopmentValue * (this.reMortgage.leverage / 100);
    },
    monthlyRepaymentsFullRepaymentMortgage() {
      // Prevent null values & ensure all values are set
      if (this.reMortgage.annualInterestRate === null || this.reMortgage.repaymentPeriod === null) {
        return 0;
      }

      const monthlyInterestRate = this.reMortgage.annualInterestRate / 100 / 12;
      const numberOfPayments = this.reMortgage.repaymentPeriod * 12;

      const amount = this.loanedAmount * ((monthlyInterestRate * Math.pow(1 + monthlyInterestRate, numberOfPayments)) / (Math.pow(1 + monthlyInterestRate, numberOfPayments) - 1));

      if (amount > 0) {
        displayNextElement('.annual-net-profit');

        // Hide arrow indicator
        document.querySelector('.arrow-indicator').style.display = 'none';
      }

      return amount;
    },
    monthlyRepaymentsInterestOnly() {
      // Prevent null values & ensure all values are set
      if (this.reMortgage.annualInterestRate === null) {
        return 0;
      }

      return this.loanedAmount * (this.reMortgage.annualInterestRate / 100 / 12);
    },

    // Annual Net Profit
    grossMonthlyProfit() {
      return this.totalMonthlyRent - (this.totalMonthlyCosts + this.monthlyRepaymentsFullRepaymentMortgage);
    },
    annualGrossProfit() {
      return this.grossMonthlyProfit * 12;
    },
    annualNetProfitAfterTax() {
      return this.annualGrossProfit - (this.annualGrossProfit * 0.19);
    },



  },
  methods: {
    calculate() {
      this.totals.cashLeftIn = this.totalCashIn - this.loanedAmount;
      this.totals.annualROI = (this.annualNetProfitAfterTax / this.totals.cashLeftIn) * 100;

      //this.totals.cashLeftIn = this.totals.cashLeftIn.toFixed(2);
      this.totals.stringCashLeftIn = this.totals.cashLeftIn.toLocaleString('en-UK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
      this.totals.annualROI = this.totals.annualROI.toFixed();

      this.calculated = true;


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
    formatNumber(value) {
      // Remove formatting and update the reactive object when writing
        const rawValue = parseFloat(value.replace(/,/g, '')); // Remove commas
        return isNaN(rawValue) ? null : rawValue; // Store as numeric
    },
  },
};
</script>

<style scoped lang="scss">
label {
    font-size: 16px;
  }
.deal-analyzer {
  .text-transparent {
    color: transparent;
  }

  .wpcf7-form-control-wrap {
    display: block;
    margin-bottom: 0.8rem;

    &[data-prefix] {
      &:before {
        font-size: theme('fontSize.sm');
        width: 35px;
        text-align: center;
      }

      input[type="number"],
      input[type="text"] {
        padding-left: 58px;
      }
    }

    input[type="number"],
    input[type="text"],
    .wpcf7-select {
      font-size: theme('fontSize.sm');
      padding: 18px 10px;
    }

    .wpcf7-select {
      padding-left: 25px;
    }
  }

  span.wpcf7-form-control[disabled] {
    font-size: 0.8rem;
    padding: 18px 10px 18px 58px;
    background-color: #DCDCDC;
    border-radius: 5px;
    width: 100%;
    display: block;
    outline: none !important;

    @media (min-width: 1024px) {
      max-width: 385px;
    }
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
