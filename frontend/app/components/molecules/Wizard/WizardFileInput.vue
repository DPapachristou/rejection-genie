<template>
  <label
    for="cv-upload"
    class="block mb-1.5 dense:mb-1 text-[15px] font-medium text-text"
  >
    {{ field.label }}
  </label>
  <input
    id="cv-upload"
    ref="fileInput"
    type="file"
    class="hidden"
    :accept="field.accept"
    @change="handleFileChange"
  />
  <button
    type="button"
    :aria-invalid="ARIA_INVALID[state]"
    :aria-describedby="DESCRIBED_BY[state]"
    :class="[
      'w-full px-3.5 py-3 dense:py-2 text-left text-[15px] rounded-control cursor-pointer transition-colors duration-150',
      'bg-surface-2 border border-dashed focus-visible:outline-none focus-visible:ring-[3px]',
      STATE_CLASSES[state],
    ]"
    @click="fileInput.click()"
  >
    {{ buttonText }}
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
    {{ field.help }}
  </p>
</template>

<script setup>
import { useWizardStore } from "~/stores/wizard";

import style from "./Wizard.module.scss";

const props = defineProps({
  // The `cv` field from the wizard config: label, placeholder, help, accept, max_kb.
  field: {
    type: Object,
    required: true,
  },
});

const STATE_CLASSES = {
  empty: "border-border hover:border-gold focus-visible:border-gold focus-visible:ring-gold/20 text-muted",
  selected: "border-border hover:border-gold focus-visible:border-gold focus-visible:ring-gold/20 text-text",
  error: "border-danger focus-visible:border-danger focus-visible:ring-danger/25 text-muted",
};
const ARIA_INVALID = { empty: undefined, selected: undefined, error: "true" };
const DESCRIBED_BY = { empty: "cv-help", selected: "cv-help", error: "cv-error cv-help" };

const wizardStore = useWizardStore();
const cvFile = computed(() => wizardStore.getCvFile);
const fileInput = ref(null);
const cvError = ref("");

// "error" | "selected" | "empty"
const state = computed(() => {
  if (cvError.value) {
    return "error";
  }
  return cvFile.value ? "selected" : "empty";
});

const buttonText = computed(() => cvFile.value?.name ?? props.field.placeholder);

// `accept` only filters the picker: users can still choose "All files", so check here too.
const isPdf = (file) => file.type === "application/pdf" || file.name.toLowerCase().endsWith(".pdf");

const handleFileChange = (event) => {
  const file = event.target.files[0] || null;
  cvError.value = "";

  if (file && !isPdf(file)) {
    cvError.value = "Please upload your CV as a PDF.";
  } else if (file && file.size > props.field.max_kb * 1024) {
    cvError.value = "Your CV must be 5 MB or smaller.";
  }

  if (cvError.value) {
    wizardStore.setCvFile(null);
    event.target.value = "";
    return;
  }

  wizardStore.setCvFile(file);
};
</script>
