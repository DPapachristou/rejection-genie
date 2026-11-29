<template>
  <div class="w-full flex flex-col fit:max-h-full fit:min-h-0">
    <div class="mb-6 shrink-0 desktop:mb-4 dense:mb-3">
      <h3 class="mb-1 text-[clamp(22px,2.2vw,26px)] font-bold leading-[1.2] tracking-[-0.02em] text-text
               desktop:mb-2 desktop:text-[clamp(24px,3vw,30px)] dense:mb-1 dense:text-[clamp(22px,2.2vw,26px)]">
        {{ currentStep }}
      </h3>
      <p class="text-sm text-muted desktop:text-[15px] dense:text-sm">
        {{ stepData?.description }}
      </p>
    </div>

    <Card class="flex flex-col p-7 mobile:p-5 desktop:p-5 dense:p-4 fit:min-h-0">
      <div
        class="flex flex-col fit:min-h-0 fit:overflow-y-auto fit:-m-1 fit:p-1 dense:[--field-gap:8px]
               desktop:grid desktop:grid-cols-3 desktop:gap-x-4 desktop:items-start desktop:content-start"
      >
        <div
          v-for="field in fields"
          :key="field.id"
          :class="[style.formGroup, 'min-w-0', !inlineFieldIds.includes(field.id) && 'desktop:col-span-3']"
        >
          <label class="block mb-1.5 dense:mb-1 text-[15px] font-medium text-text">
            {{ field.label }}
          </label>
          <Input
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

      <div class="flex justify-between items-center gap-3 shrink-0 mt-3 pt-6 desktop:mt-1 desktop:pt-4 border-t border-border
                  flow:sticky flow:bottom-0 flow:z-10 flow:bg-surface flow:-mx-5 flow:px-5 flow:-mb-5
                  flow:pb-[max(1.25rem,env(safe-area-inset-bottom))] flow:rounded-b-[calc(var(--radius-card)-1px)]
                  dense:-mx-4 dense:px-4 dense:-mb-4 dense:pb-4 dense:pt-3">
        <Button @click="handlePrevious" variant="ghost">← Previous</Button>
        <Button @click="handleNext">Continue →</Button>
      </div>
    </Card>
  </div>
</template>

<script setup>
import Input from '~/components/atoms/Input.vue';
import { useWizardStore } from '~/stores/wizard';  
import Button from '~/components/atoms/Button.vue';
import Card from '~/components/atoms/Card/Card.vue';

import style from './Wizard.module.scss';

const wizardStore = useWizardStore();
const fields = computed(() => wizardStore.getCurrentStepFields);
const currentStep = computed(() => wizardStore.getWizardCurrentStep);
const stepData = computed(() => wizardStore.getWizardStepData);

// Layout only: these fields share one row on desktop; every other field spans the full width.
const inlineFieldIds = ['currency', 'period', 'salaryType'];
const errors = ref({});

const handleNext = () => {
  errors.value = {};

  let isValid = true;

  const salaryDiscussedField = fields.value.find(f => f.id === 'salary discussed');
  const isSalaryYes = salaryDiscussedField?.value === 'Yes';

  if (salaryDiscussedField?.value === 'No') {
      isValid = true;
  }

  fields.value.forEach(field => {
    if (field.required && !field.value) {
      errors.value[field.id] = 'This field is required';
      isValid = false;
    }

    const conditionalFields = ['currency', 'amount', 'period', 'salaryType'];

    if (isSalaryYes && conditionalFields.includes(field.id) && !field.value) {
      errors.value[field.id] = 'Please fill this field since salary was discussed';
      isValid = false;
    }
    if (field.validationType === 'number') {
        if (field.value && isNaN(field.value)) {
          errors.value[field.id] = 'Please enter a valid number';
          isValid = false;
        }
    }
  });

  if (isValid) {
  wizardStore.setWizardCurrentStep('Job Description');
  }
};

const handlePrevious = () => {
  wizardStore.setWizardCurrentStep('Hiring Process');
};
</script>