<template>
  <section aria-labelledby="results-next-steps">
    <h2
      id="results-next-steps"
      class="mb-[18px]"
      :class="style.title"
    >
      What you can do next
    </h2>
    <ul class="grid gap-3">
      <ArrowItem
        v-for="(step, index) in steps"
        :key="index"
        as="li"
        :title="step.action"
        :text="step.why"
      />
    </ul>
  </section>
</template>

<script setup>
import ArrowItem from "~/components/molecules/ArrowItem.vue";

import style from "./ResultsNextSteps.module.scss";

defineProps({
  steps: {
    type: Array,
    required: true,
  },
});
</script>
