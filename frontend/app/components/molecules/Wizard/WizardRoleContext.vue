<template>
  <div class="w-full">
  <div class="mb-6">
    <h3 class="mb-2 text-[clamp(24px,3vw,30px)] font-bold leading-[1.2] tracking-[-0.02em] text-text">{{ currentStep }}</h3>
    <p class="text-[15px] text-muted">{{ stepData?.description }}</p>
  </div>
  <Card class="p-7 mobile:p-5">
    <div class="flex flex-col">
      <div v-for="field in fields" :key="field.id" :class="style.formGroup">
        <label class="block mb-2 text-[15px] font-medium text-text">
          {{ field.label }}   
        </label>
        <Input 
          @update:modelValue="field.id === 'country' ? handleCountryChange($event) : null"
          :error="errors[field.id]"
          v-model="field.value"
          :placeholder="field.placeholder" 
          :type="field.type"
          :option="field.options"
          />
        <span v-if="errors[field.id]" :class="style.errorMessage">
          <span>✦</span> {{ errors[field.id] }}
        </span>
      </div>
    </div>

      <div class="flex justify-between items-center gap-3 mt-3 pt-6 border-t border-border">
      <div></div>
      <Button @click="handleNext">Continue →</Button>
      </div>
  </Card>
  </div>
</template>

<script setup>
import Input from '~/components/atoms/Input.vue';
import { useWizardStore } from '~/stores/wizard';
import Card from '~/components/atoms/Card/Card.vue';
import Button from '~/components/atoms/Button.vue';
import { getParamByISO } from 'iso-country-currency';
import countries from 'i18n-iso-countries';

import style from './Wizard.module.scss';

const wizardStore = useWizardStore();
const fields = computed(() => wizardStore.getCurrentStepFields);
const currentStep = computed(() => wizardStore.getWizardCurrentStep);
const stepData = computed(() => wizardStore.getWizardStepData);
const errors = ref({});

const handleCountryChange = (countryName) => {
  const countryCode = countries.getAlpha2Code(countryName, 'en');
  
  if (countryCode) {
    const currency = getParamByISO(countryCode, 'currency');
    
    wizardStore.setFieldValue('Salary & Benefits', 'currency', currency);
  }
};

const handleNext = () => {
  errors.value = {};

  let isValid = true;

  fields.value.forEach(field => {
    if (field.required && !field.value) {
      errors.value[field.id] = 'This field is required';
      isValid = false;
    }
  });

  if (isValid) {
  wizardStore.setWizardCurrentStep('Hiring Process');
  }
};

watch(fields, (newFields) => {
    newFields.forEach(field => {
      if (field.value && errors.value[field.id]) {
        delete errors.value[field.id];
      }
    });
  },
  { deep: true }
);
</script>