<template>
  <!-- Step 1's illustration: the wizard's progress, on step 3. -->
  <ol class="grid gap-2.5">
    <li
      v-for="step in steps"
      :key="step.label"
      class="flex items-center gap-3 px-4 py-3.5"
      :class="[style.step, STATUS_CLASSES[step.status]]"
    >
      <span
        class="w-[22px] h-[22px] shrink-0"
        :class="style.dot"
        aria-hidden="true"
      ></span>
      {{ step.label }}
    </li>
  </ol>
</template>

<script setup>
import style from "./ExampleSteps.module.scss";

const STATUS_CLASSES = { done: style.done, current: style.current, upcoming: style.upcoming };

const steps = [
  { label: "Role context", status: "done" },
  { label: "Hiring process", status: "done" },
  { label: "Salary & benefits", status: "current" },
  { label: "Job description", status: "upcoming" },
  { label: "Your impression", status: "upcoming" },
];
</script>
