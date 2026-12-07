<template>
  <aside
    aria-label="Progress"
    class="p-5"
    :class="style.progress"
  >
    <p
      class="mb-3"
      :class="style.label"
    >
      {{ label }}
    </p>
    <div
      class="h-1.5 mb-[18px] mobile:mb-0"
      :class="style.bar"
      aria-hidden="true"
    >
      <span
        class="block h-full"
        :class="style.fill"
        :style="fillStyle"
      ></span>
    </div>
    <!-- Desktop only: on mobile the label and the bar are enough. -->
    <ol class="grid gap-1 mobile:hidden">
      <li
        v-for="step in steps"
        :key="step.id"
        class="flex items-center gap-3 px-3 py-2.5 dense:py-1.5"
        :class="[style.item, STATUS_CLASSES[step.status]]"
        :aria-current="ARIA_CURRENT[step.status]"
      >
        <span
          class="grid place-items-center w-[26px] h-[26px] shrink-0"
          :class="style.marker"
        >
          {{ step.marker }}
        </span>
        {{ step.title }}
      </li>
    </ol>
  </aside>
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

const label = computed(() => `Step ${currentStepIndex.value + 1} of ${props.steps.length}`);

// Empty on the first step, full on the last (the mockup's step 3 of 5 is half full).
const fillStyle = computed(() => {
  const lastIndex = Math.max(1, props.steps.length - 1);
  return { width: `${(currentStepIndex.value / lastIndex) * 100}%` };
});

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
