<template>
  <div class="w-full">
    <div class="mb-6">
      <h3 class="mb-2 text-[clamp(24px,3vw,30px)] font-bold leading-[1.2] tracking-[-0.02em] text-text">
        {{ currentStep }}
      </h3>
      <p class="text-[15px] text-muted">
        {{ stepData?.description }}
      </p>
    </div>

    <Card class="p-7 mobile:p-5">
      <div class="flex flex-col">
        <div v-for="field in fields" :key="field.id" :class="style.formGroup">
          <label class="block mb-2 text-[15px] font-medium text-text">
            {{ field.label }}
          </label>
          <Input
            v-model="field.value"
            :placeholder="field.placeholder"
            :type="field.type"
            :option="field.options"
          />
        </div>

        <!-- File Upload -->
        <div :class="style.formGroup">
          <label class="block mb-2 text-[15px] font-medium text-text">
            Upload your CV/Resume (optional)
          </label>
          <input
            type="file"
            ref="fileInput"
            class="hidden"
            @change="handleFileChange"
            accept=".pdf,.doc,.docx"
          />
          <button
            @click="fileInput.click()"
            type="button"
            :class="[
              'w-full px-3.5 py-3 text-left text-[15px] rounded-control cursor-pointer transition-colors duration-150',
              'bg-surface-2 border border-dashed border-border hover:border-gold',
              'focus-visible:outline-none focus-visible:border-gold focus-visible:ring-[3px] focus-visible:ring-gold/20',
              cvFile ? 'text-text' : 'text-muted',
            ]"
          >
            {{ cvFile ? cvFile.name : 'Choose file...' }}
          </button>
          <p v-if="cvFile" class="mt-2 text-[13px] text-gold">
            <span>✦</span> {{ cvFile.name }} selected
          </p>
          <p class="mt-1.5 text-[13px] text-muted">PDF, DOC, or DOCX — max 5MB</p>
        </div>
      </div>

      <div class="flex justify-between items-center gap-3 mt-3 pt-6 border-t border-border">
        <Button @click="handlePrevious" variant="ghost">← Previous</Button>
        <Button @click="handleNext">Continue →</Button>
      </div>
    </Card>
  </div>
</template>

<script setup>
import Input from '~/components/atoms/Input.vue';
import { computed, ref } from 'vue';
import { useWizardStore } from '~/stores/wizard';
import Button from '~/components/atoms/Button.vue';
import Card from '~/components/atoms/Card/Card.vue';

import style from './Wizard.module.scss';

const wizardStore = useWizardStore();
const fields = computed(() => wizardStore.getCurrentStepFields);
const currentStep = computed(() => wizardStore.getWizardCurrentStep);
const stepData = computed(() => wizardStore.getWizardStepData);
const fileInput = ref(null)
const cvFile = computed(() => wizardStore.cvFile)

const handleFileChange = (event) => {
  const file = event.target.files[0] || null
  wizardStore.setCvFile(file)
}

const handleNext = () => {
  wizardStore.setWizardCurrentStep('Your Impression');
};

const handlePrevious = () => {
  wizardStore.setWizardCurrentStep('Salary & Benefits');
};
</script>