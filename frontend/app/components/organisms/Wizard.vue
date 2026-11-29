<template>
  <!-- Default: both columns top-aligned at their natural height; the page scrolls if needed.
       short (desktop, < 720px tall, incl. dense): natural height, columns centered on each other; the layout's <main>
       centers the whole grid vertically while it fits, and grows (page scrolls) when it doesn't.
       fit (desktop, >= 720px tall): one row exactly as tall as the available space, both columns
       centered in it, and the step column capped at that height so its card body can scroll. -->
  <div
    class="grid grid-cols-[240px_minmax(0,1fr)] gap-12 items-start short:items-center mobile:grid-cols-1 mobile:gap-6
           fit:h-full fit:grid-rows-[minmax(0,1fr)] fit:items-center"
  >
    <!-- Step list keeps its own (compact) height; on short desktop windows it stays in view while the page scrolls. -->
    <WizardProgress class="self-start desktop:sticky desktop:top-6 fit:self-center short:self-center" />
    <div class="min-w-0 fit:flex fit:flex-col fit:max-h-full fit:min-h-0">
      <component :is="wizardComponentToShow" />
    </div>
  </div>
</template>

<script setup>
import { useWizardStore } from '../../stores/wizard.js';
import WizardRoleContext from '../molecules/Wizard/WizardRoleContext.vue';
import WizardHiringProcess from '../molecules/Wizard/WizardHiringProcess.vue';
import WizardSalaryBenefits from '../molecules/Wizard/WizardSalaryBenefits.vue';
import WizardJobDescription from '../molecules/Wizard/WizardJobDescription.vue';
import WizardYourImpression from '../molecules/Wizard/WizardYourImpression.vue';
import WizardProgress from '../molecules/WizardProgress.vue';

const wizardStore = useWizardStore();
const currentStep = computed(() => wizardStore.getWizardCurrentStep);

const wizardComponentToShow = computed(() => ({
    'Role Context': WizardRoleContext,
    'Hiring Process': WizardHiringProcess,
    'Salary & Benefits': WizardSalaryBenefits,
    'Job Description': WizardJobDescription,
    'Your Impression': WizardYourImpression,
    }[currentStep.value]));

</script>
