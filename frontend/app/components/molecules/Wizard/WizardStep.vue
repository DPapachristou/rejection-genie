<template>
  <div class="w-full flex flex-col fit:max-h-full fit:min-h-0">
    <div class="mb-6 shrink-0 desktop:mb-4 dense:mb-3">
      <h3
        class="mb-1 desktop:mb-2 dense:mb-1"
        :class="style.title"
      >
        {{ step.title }}
      </h3>
      <p :class="style.description">
        {{ step.description }}
      </p>
    </div>

    <Card class="flex flex-col p-7 mobile:p-5 desktop:p-5 dense:p-4 fit:min-h-0">
      <div
        class="flex flex-col fit:min-h-0 fit:-m-1 fit:p-1 desktop:grid desktop:grid-cols-6 desktop:gap-x-4 desktop:items-start desktop:content-start"
        :class="style.fields"
      >
        <div
          v-for="field in fields"
          :key="field.name"
          :class="[fieldStyle.formGroup, 'min-w-0 mb-3 dense:mb-2', field.widthClass]"
        >
          <WizardFileInput
            v-if="field.isFile"
            :field="field"
          />
          <template v-else>
            <label
              class="block mb-1.5 dense:mb-1"
              :class="fieldStyle.label"
            >
              {{ field.label }}
            </label>
            <Input
              :model-value="field.value"
              :type="field.type"
              :placeholder="field.placeholder"
              :options="field.options"
              :error="field.error"
              @update:model-value="handleInput(field, $event)"
            />
            <span
              v-if="field.error"
              class="flex items-center gap-1 mt-1.5"
              :class="fieldStyle.errorMessage"
            >
              <span>✦</span>
              {{ field.error }}
            </span>
          </template>
        </div>
      </div>

      <div
        class="flex justify-between items-center gap-3 shrink-0 mt-3 pt-6 desktop:mt-1 desktop:pt-4 flow:-mx-5 flow:px-5 flow:-mb-5 flow:pb-[max(1.25rem,env(safe-area-inset-bottom))] dense:-mx-4 dense:px-4 dense:-mb-4 dense:pb-4 dense:pt-3"
        :class="style.actions"
      >
        <div v-if="isFirstStep"></div>
        <Button
          v-else
          variant="ghost"
          @click="emit('previous')"
        >
          ← Previous
        </Button>
        <Button @click="handleNext">{{ nextLabel }}</Button>
      </div>
    </Card>
  </div>
</template>

<script setup>
import Input from "~/components/atoms/Input.vue";
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";
import WizardFileInput from "~/components/molecules/Wizard/WizardFileInput.vue";
import { useWizardStore } from "~/stores/wizard";
import { applyFieldEffects, clearsErrorsOnInput, validateField } from "~/utils/wizardFields";

import style from "./WizardStep.module.scss";
import fieldStyle from "./Wizard.module.scss";

const props = defineProps({
  // The current step from the wizard config: { id, title, description, fields }.
  step: {
    type: Object,
    required: true,
  },
  isFirstStep: {
    type: Boolean,
    default: false,
  },
  isLastStep: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["previous", "next", "submit"]);

// Six columns on desktop, so halves (dense layout only) and thirds share one grid. Mobile is one column.
const WIDTH_CLASSES = {
  full: "desktop:col-span-6",
  half: "desktop:col-span-6 dense:col-span-3",
  third: "desktop:col-span-2",
};

const wizardStore = useWizardStore();
const values = computed(() => wizardStore.getValues);
const errors = ref({});

const fields = computed(() =>
  props.step.fields.map((field) => ({
    ...field,
    isFile: field.type === "file",
    value: values.value[field.name] ?? "",
    error: errors.value[field.name] ?? "",
    widthClass: WIDTH_CLASSES[field.width],
  })),
);

const nextLabel = computed(() => (props.isLastStep ? "Summon the Genie" : "Continue →"));

const setValue = (name, value) => wizardStore.setValue(name, value);

const clearFilledErrors = () => {
  for (const field of props.step.fields) {
    if (errors.value[field.name] && values.value[field.name]) {
      delete errors.value[field.name];
    }
  }
};

const handleInput = (field, value) => {
  setValue(field.name, value);
  applyFieldEffects(field, value, setValue);

  if (clearsErrorsOnInput(props.step)) {
    clearFilledErrors();
  }
};

const handleNext = () => {
  errors.value = Object.fromEntries(
    props.step.fields
      .map((field) => [field.name, validateField(field, values.value)])
      .filter(([, message]) => message),
  );

  if (Object.keys(errors.value).length > 0) {
    return;
  }

  emit(props.isLastStep ? "submit" : "next");
};
</script>
