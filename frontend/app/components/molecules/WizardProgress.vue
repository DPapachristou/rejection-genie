<template>
  <nav
    aria-label="Wizard steps"
    class="flex flex-col gap-1 p-3 bg-surface border border-gold-soft rounded-card
           mobile:flex-row mobile:justify-between mobile:gap-0 mobile:px-2 mobile:py-2.5 mobile:overflow-x-auto"
  >
    <div
      v-for="(step, index) in steps"
      :key="step.id"
      class="flex items-center gap-3 px-3 py-2 dense:py-1 rounded-control shrink-0 transition-colors duration-200 mobile:px-1.5 mobile:py-1"
      :class="step.id === currentStep && 'desktop:bg-surface-2'"
      :aria-current="step.id === currentStep ? 'step' : undefined"
    >
      <div
        class="grid place-items-center w-9 h-9 shrink-0 rounded-full border-[1.5px] text-[15px] font-semibold transition-colors duration-200"
        :class="[
          step.id === currentStep && 'border-gold bg-gold text-on-gold',
          isCompleted(index) && step.id !== currentStep && 'border-gold text-gold',
          !isCompleted(index) && step.id !== currentStep && 'border-border text-muted',
        ]"
      >
        <span v-if="isCompleted(index) && step.id !== currentStep">✓</span>
        <span v-else>{{ index + 1 }}</span>
      </div>
      <span
        class="text-[15px] transition-colors duration-200 mobile:sr-only"
        :class="[
          step.id === currentStep && 'text-text font-semibold',
          step.id !== currentStep && 'text-muted',
        ]"
      >
        {{ step.id }}
      </span>
    </div>
  </nav>
</template>

<script setup>
import { useWizardStore } from '~/stores/wizard';

const wizardStore = useWizardStore();
const steps = computed(() => wizardStore.steps);
const currentStep = computed(() => wizardStore.getWizardCurrentStep);

const currentIndex = computed(() =>
  steps.value.findIndex(s => s.id === currentStep.value)
);

const isCompleted = (index) => index < currentIndex.value;
</script>
