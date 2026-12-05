<template>
  <div class="w-full flex flex-col fit:max-h-full fit:min-h-0">
    <div class="mb-6 shrink-0 desktop:mb-4 dense:mb-3">
      <h3
        class="mb-1 text-[clamp(22px,2.2vw,26px)] font-bold leading-[1.2] tracking-[-0.02em] text-text desktop:mb-2 desktop:text-[clamp(24px,3vw,30px)] dense:mb-1 dense:text-[clamp(22px,2.2vw,26px)]"
      >
        {{ currentStep }}
      </h3>
      <p class="text-sm text-muted desktop:text-[15px] dense:text-sm">
        {{ stepData?.description }}
      </p>
    </div>

    <Card class="flex flex-col p-7 mobile:p-5 desktop:p-5 dense:p-4 fit:min-h-0">
      <div class="flex flex-col fit:min-h-0 fit:overflow-y-auto fit:-m-1 fit:p-1 dense:[--field-gap:8px]">
        <div
          v-for="field in fields"
          :key="field.id"
          :class="style.formGroup"
        >
          <label class="block mb-1.5 dense:mb-1 text-[15px] font-medium text-text">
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
          <label
            for="cv-upload"
            class="block mb-1.5 dense:mb-1 text-[15px] font-medium text-text"
          >
            Upload your CV/Resume (optional)
          </label>
          <input
            id="cv-upload"
            type="file"
            ref="fileInput"
            class="hidden"
            @change="handleFileChange"
            accept="application/pdf,.pdf"
          />
          <button
            @click="fileInput.click()"
            type="button"
            :aria-invalid="cvError ? 'true' : undefined"
            :aria-describedby="cvError ? 'cv-error cv-help' : 'cv-help'"
            :class="[
              'w-full px-3.5 py-3 dense:py-2 text-left text-[15px] rounded-control cursor-pointer transition-colors duration-150',
              'bg-surface-2 border border-dashed focus-visible:outline-none focus-visible:ring-[3px]',
              cvError
                ? 'border-danger focus-visible:border-danger focus-visible:ring-danger/25'
                : 'border-border hover:border-gold focus-visible:border-gold focus-visible:ring-gold/20',
              cvFile ? 'text-text' : 'text-muted',
            ]"
          >
            {{ cvFile ? cvFile.name : "Choose file..." }}
          </button>
          <span
            v-if="cvError"
            id="cv-error"
            role="alert"
            :class="style.errorMessage"
          >
            <span>✦</span>
            {{ cvError }}
          </span>
          <p
            v-else-if="cvFile"
            class="mt-2 text-[13px] text-gold"
          >
            <span>✦</span>
            {{ cvFile.name }} selected
          </p>
          <p
            id="cv-help"
            class="mt-1.5 text-[13px] text-muted"
          >
            PDF only, max 5 MB
          </p>
        </div>
      </div>

      <div
        class="flex justify-between items-center gap-3 shrink-0 mt-3 pt-6 desktop:mt-1 desktop:pt-4 border-t border-border flow:sticky flow:bottom-0 flow:z-10 flow:bg-surface flow:-mx-5 flow:px-5 flow:-mb-5 flow:pb-[max(1.25rem,env(safe-area-inset-bottom))] flow:rounded-b-[calc(var(--radius-card)-1px)] dense:-mx-4 dense:px-4 dense:-mb-4 dense:pb-4 dense:pt-3"
      >
        <Button
          @click="handlePrevious"
          variant="ghost"
        >
          ← Previous
        </Button>
        <Button @click="handleNext">Continue →</Button>
      </div>
    </Card>
  </div>
</template>

<script setup>
import Input from "~/components/atoms/Input.vue";
import { computed, ref } from "vue";
import { useWizardStore } from "~/stores/wizard";
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";

import style from "./Wizard.module.scss";

const wizardStore = useWizardStore();
const fields = computed(() => wizardStore.getCurrentStepFields);
const currentStep = computed(() => wizardStore.getWizardCurrentStep);
const stepData = computed(() => wizardStore.getWizardStepData);
const cvFile = computed(() => wizardStore.cvFile);
const fileInput = ref(null);

// Same limits as the backend (SubmitWizardRequest: mimes:pdf, max:5120 KB).
// `accept` only filters the picker: users can still choose "All files", so check here too.
const MAX_CV_BYTES = 5 * 1024 * 1024;
const cvError = ref("");

const isPdf = (file) => file.type === "application/pdf" || file.name.toLowerCase().endsWith(".pdf");

const handleFileChange = (event) => {
  const file = event.target.files[0] || null;
  cvError.value = "";

  if (file && !isPdf(file)) {
    cvError.value = "Please upload your CV as a PDF.";
  } else if (file && file.size > MAX_CV_BYTES) {
    cvError.value = "Your CV must be 5 MB or smaller.";
  }

  if (cvError.value) {
    wizardStore.setCvFile(null);
    event.target.value = "";
    return;
  }

  wizardStore.setCvFile(file);
};

const handleNext = () => {
  wizardStore.setWizardCurrentStep("Your Impression");
};

const handlePrevious = () => {
  wizardStore.setWizardCurrentStep("Salary & Benefits");
};
</script>
