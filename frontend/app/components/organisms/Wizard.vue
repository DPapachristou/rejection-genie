<template>
  <!-- Both columns start at the top: the progress card lines up with the form card. When the page is
       locked to the viewport (fit), the grid is only as tall as the form card (at most the page height),
       and the page centers it vertically. -->
  <div
    v-if="currentStep"
    class="grid grid-cols-[260px_minmax(0,1fr)] gap-12 items-start mobile:grid-cols-1 mobile:gap-5 fit:max-h-full fit:grid-rows-[minmax(0,auto)]"
  >
    <WizardProgress
      :class="style.progress"
      :steps="steps"
      :current-step-id="currentStep.id"
    />
    <div class="min-w-0 fit:flex fit:flex-col fit:max-h-full fit:min-h-0">
      <WizardStep
        :key="currentStep.id"
        :step="currentStep"
        :is-first-step="isFirstStep"
        :is-last-step="isLastStep"
        @previous="handlePrevious"
        @next="handleNext"
        @submit="handleSubmit"
      />
    </div>
  </div>
  <WizardSkeleton v-else />
</template>

<script setup>
import WizardProgress from "~/components/molecules/WizardProgress.vue";
import WizardStep from "~/components/molecules/Wizard/WizardStep.vue";
import WizardSkeleton from "~/components/molecules/Wizard/WizardSkeleton.vue";
import { useWizardConfig } from "~/composables/useWizardConfig";
import { useWizardStore } from "~/stores/wizard";
import { useWizard } from "~/composables/useWizard";

import style from "./Wizard.module.scss";

await useWizardConfig();

const wizardStore = useWizardStore();
const router = useRouter();
const { startSubmission } = useWizard();

const steps = computed(() => wizardStore.getSteps);

// No (or an unknown) current step id means the first step.
const currentStepIndex = computed(() =>
  Math.max(
    0,
    steps.value.findIndex((step) => step.id === wizardStore.getCurrentStepId),
  ),
);
const currentStep = computed(() => steps.value[currentStepIndex.value] ?? null);
const isFirstStep = computed(() => currentStepIndex.value === 0);
const isLastStep = computed(() => currentStepIndex.value === steps.value.length - 1);
const previousStepId = computed(() => steps.value[currentStepIndex.value - 1]?.id ?? null);
const nextStepId = computed(() => steps.value[currentStepIndex.value + 1]?.id ?? null);

const handlePrevious = () => wizardStore.setCurrentStepId(previousStepId.value);

const handleNext = () => wizardStore.setCurrentStepId(nextStepId.value);

const handleSubmit = () => {
  startSubmission();
  router.push("/processing");
};
</script>
