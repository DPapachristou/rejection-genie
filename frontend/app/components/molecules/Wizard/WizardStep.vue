<template>
  <Card
    variant="raised"
    class="w-full flex flex-col p-10 mobile:px-5 mobile:py-6 dense:p-6 fit:max-h-full fit:min-h-0"
  >
    <div class="shrink-0">
      <Chip variant="accent">{{ step.title }}</Chip>
      <h1
        class="mt-3.5 dense:mt-2"
        :class="style.title"
      >
        {{ step.headline }}
      </h1>
      <p
        class="mt-2.5 dense:mt-1"
        :class="style.description"
      >
        {{ step.description }}
      </p>
    </div>

    <div class="flex flex-col mt-8 dense:mt-4 fit:min-h-0">
      <div
        class="flex flex-col gap-5 fit:min-h-0 fit:-m-1 fit:p-1 desktop:grid desktop:grid-cols-6 desktop:items-start desktop:content-start dense:gap-x-4 dense:gap-y-3"
        :class="style.fields"
      >
        <div
          v-for="field in fields"
          :key="field.name"
          :data-field="field.name"
          :class="[fieldStyle.formGroup, 'min-w-0', field.widthClass]"
        >
          <WizardFileInput
            v-if="field.isFile"
            :field="field"
          />
          <template v-else>
            <label
              :for="field.id"
              class="block mb-2 dense:mb-1.5"
              :class="fieldStyle.label"
            >
              {{ field.label }}
            </label>
            <Input
              :id="field.id"
              :error-id="field.errorId"
              :model-value="field.value"
              :type="field.type"
              :placeholder="field.placeholder"
              :options="field.options"
              :error="field.error"
              @update:model-value="handleInput(field, $event)"
            />
            <p
              v-if="field.error"
              :id="field.errorId"
              class="mt-1.5"
              :class="fieldStyle.errorMessage"
            >
              {{ field.error }}
            </p>
          </template>
        </div>
      </div>
    </div>

    <!-- When the page scrolls (flow), the row sticks to the bottom of the screen and reaches the card's
         edges: its negative margins and padding match the card's padding at each size. -->
    <div
      class="flex justify-between items-center gap-3 shrink-0 mt-9 pt-6 dense:mt-4 dense:pt-4 mobile:-mx-5 mobile:px-5 mobile:-mb-6 mobile:pb-[max(1.5rem,env(safe-area-inset-bottom))] short:-mx-10 short:px-10 short:-mb-10 short:pb-10 dense:-mx-6 dense:px-6 dense:-mb-6 dense:pb-6"
      :class="style.actions"
    >
      <div
        v-if="isFirstStep"
        class="mobile:hidden"
      ></div>
      <Button
        v-else
        variant="ghost"
        class="mobile:flex-1"
        @click="emit('previous')"
      >
        ← Previous
      </Button>
      <Button
        class="mobile:flex-1"
        @click="handleNext"
      >
        {{ nextLabel }}
      </Button>
    </div>
  </Card>
</template>

<script setup>
import Input from "~/components/atoms/Input.vue";
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";
import Chip from "~/components/atoms/Chip.vue";
import WizardFileInput from "~/components/molecules/Wizard/WizardFileInput.vue";
import { useWizardStore } from "~/stores/wizard";
import { applyFieldEffects, clearsErrorsOnInput, validateField } from "~/utils/wizardFields";
import { scrollBehavior } from "~/utils/scrollToSection";

import style from "./WizardStep.module.scss";
import fieldStyle from "./Wizard.module.scss";

const props = defineProps({
  // The current step from the wizard config: { id, title, headline, description, fields }.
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

// Six columns on desktop, so halves and thirds share one grid. Mobile is one column.
const WIDTH_CLASSES = {
  full: "desktop:col-span-6",
  half: "desktop:col-span-3",
  third: "desktop:col-span-2",
};

const wizardStore = useWizardStore();
const values = computed(() => wizardStore.getValues);
const errors = ref({});

const fields = computed(() =>
  props.step.fields.map((field) => ({
    ...field,
    isFile: field.type === "file",
    id: `wizard-${field.name}`,
    errorId: `wizard-${field.name}-error`,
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

// Focuses the first field with an error and scrolls its whole group (label, control, message) into view:
// inside the card when the page is locked to the viewport, otherwise the page.
const revealFirstError = async () => {
  const field = props.step.fields.find((candidate) => errors.value[candidate.name]);
  if (!field) {
    return;
  }

  await nextTick();
  const group = document.querySelector(`[data-field="${field.name}"]`);
  group?.scrollIntoView({ behavior: scrollBehavior(), block: "nearest" });
  document.getElementById(`wizard-${field.name}`)?.focus({ preventScroll: true });
};

const handleNext = () => {
  errors.value = Object.fromEntries(
    props.step.fields
      .map((field) => [field.name, validateField(field, values.value)])
      .filter(([, message]) => message),
  );

  if (Object.keys(errors.value).length > 0) {
    revealFirstError();
    return;
  }

  emit(props.isLastStep ? "submit" : "next");
};
</script>
