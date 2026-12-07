<template>
  <label
    for="cv-upload"
    class="block mb-1.5 dense:mb-1"
    :class="fieldStyle.label"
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
    class="w-full px-3.5 py-3 dense:py-2"
    :class="[style.button, STATE_CLASSES[state]]"
    @click="openFilePicker"
  >
    {{ buttonText }}
  </button>
  <span
    v-if="cvError"
    id="cv-error"
    role="alert"
    class="flex items-center gap-1 mt-1.5"
    :class="fieldStyle.errorMessage"
  >
    <span>✦</span>
    {{ cvError }}
  </span>
  <p
    v-else-if="cvFile"
    class="mt-2"
    :class="style.selectedNote"
  >
    <span>✦</span>
    {{ cvFile.name }} selected
  </p>
  <p
    id="cv-help"
    class="mt-1.5"
    :class="style.help"
  >
    {{ field.help }}
  </p>
</template>

<script setup>
import { useWizardStore } from "~/stores/wizard";

import style from "./WizardFileInput.module.scss";
import fieldStyle from "./Wizard.module.scss";

const props = defineProps({
  // The `cv` field from the wizard config: label, placeholder, help, accept, max_kb.
  field: {
    type: Object,
    required: true,
  },
});

const STATE_CLASSES = { empty: style.empty, selected: style.selected, error: style.error };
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

const openFilePicker = () => fileInput.value.click();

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
