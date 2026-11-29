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
      </div>

      <div class="flex justify-between items-center gap-3 mt-3 pt-6 border-t border-border">
        <Button @click="handlePrevious" variant="ghost">← Previous</Button>
        <Button @click="handleNext">Summon the Genie</Button>
      </div>
    </Card>
  </div>
</template>

<script setup>
import Input from '~/components/atoms/Input.vue';
import { useWizardStore } from '~/stores/wizard';
import { useWizard } from '~/composables/useWizard';
import Button from '~/components/atoms/Button.vue';
import { computed } from 'vue';
import Card from '~/components/atoms/Card/Card.vue';

import style from './Wizard.module.scss';

const wizardStore = useWizardStore();
const { startSubmission } = useWizard();
const fields = computed(() => wizardStore.getCurrentStepFields);
const currentStep = computed(() => wizardStore.getWizardCurrentStep);
const stepData = computed(() => wizardStore.getWizardStepData);

const router = useRouter()

const handleNext = () => {
  startSubmission(wizardStore.fields)
  router.push('/processing')
}

const handlePrevious = () => {
  wizardStore.setWizardCurrentStep('Job Description');
};
</script>