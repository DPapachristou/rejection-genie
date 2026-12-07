<template>
  <nav
    aria-label="Wizard steps"
    class="flex flex-col gap-1 p-3 mobile:flex-row mobile:justify-between mobile:gap-0 mobile:px-2 mobile:py-2.5"
    :class="style.nav"
  >
    <div
      v-for="step in steps"
      :key="step.id"
      class="flex items-center gap-3 px-3 py-2 dense:py-1 shrink-0 mobile:px-1.5 mobile:py-1"
      :class="[style.item, STATUS_CLASSES[step.status]]"
      :aria-current="ARIA_CURRENT[step.status]"
    >
      <div
        class="grid place-items-center w-9 h-9 shrink-0"
        :class="style.marker"
      >
        <span>{{ step.marker }}</span>
      </div>
      <span :class="style.label">
        {{ step.title }}
      </span>
    </div>
  </nav>
</template>

<script setup>
import style from "./WizardProgress.module.scss";

const props = defineProps({
  // The steps from the wizard config: [{ id, title, ... }].
  steps: {
    type: Array,
    required: true,
  },
  currentStepId: {
    type: String,
    default: null,
  },
});

// The marker and label colours follow the status class on the step (see the module).
const STATUS_CLASSES = { done: style.done, current: style.current, upcoming: style.upcoming };
const ARIA_CURRENT = { done: undefined, current: "step", upcoming: undefined };

// No (or an unknown) current step id means the first step.
const currentStepIndex = computed(() =>
  Math.max(
    0,
    props.steps.findIndex((step) => step.id === props.currentStepId),
  ),
);

// 'done' | 'current' | 'upcoming'
const resolveStatus = (index) => {
  if (index < currentStepIndex.value) {
    return "done";
  }
  return index === currentStepIndex.value ? "current" : "upcoming";
};

// A check mark for done steps, the step number otherwise.
const steps = computed(() =>
  props.steps.map((step, index) => {
    const status = resolveStatus(index);

    return { id: step.id, title: step.title, status, marker: status === "done" ? "✓" : index + 1 };
  }),
);
</script>
