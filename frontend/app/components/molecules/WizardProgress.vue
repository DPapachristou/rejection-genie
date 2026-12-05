<template>
  <nav
    aria-label="Wizard steps"
    class="flex flex-col gap-1 p-3 bg-surface border border-gold-soft rounded-card mobile:flex-row mobile:justify-between mobile:gap-0 mobile:px-2 mobile:py-2.5 mobile:overflow-x-auto"
  >
    <div
      v-for="step in steps"
      :key="step.id"
      class="flex items-center gap-3 px-3 py-2 dense:py-1 rounded-control shrink-0 transition-colors duration-200 mobile:px-1.5 mobile:py-1"
      :class="ITEM_CLASSES[step.status]"
      :aria-current="ARIA_CURRENT[step.status]"
    >
      <div
        class="grid place-items-center w-9 h-9 shrink-0 rounded-full border-[1.5px] text-[15px] font-semibold transition-colors duration-200"
        :class="MARKER_CLASSES[step.status]"
      >
        <span>{{ step.marker }}</span>
      </div>
      <span
        class="text-[15px] transition-colors duration-200 mobile:sr-only"
        :class="LABEL_CLASSES[step.status]"
      >
        {{ step.title }}
      </span>
    </div>
  </nav>
</template>

<script setup>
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

const ITEM_CLASSES = { done: "", current: "desktop:bg-surface-2", upcoming: "" };
const ARIA_CURRENT = { done: undefined, current: "step", upcoming: undefined };
const MARKER_CLASSES = {
  done: "border-gold text-gold",
  current: "border-gold bg-gold text-on-gold",
  upcoming: "border-border text-muted",
};
const LABEL_CLASSES = { done: "text-muted", current: "text-text font-semibold", upcoming: "text-muted" };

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
