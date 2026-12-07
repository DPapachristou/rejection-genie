<template>
  <section aria-labelledby="results-next-steps">
    <h2
      id="results-next-steps"
      class="mb-4"
      :class="style.title"
    >
      What you can do next
    </h2>
    <Card class="p-7 mobile:p-5">
      <ul class="grid gap-5">
        <li
          v-for="(step, index) in steps"
          :key="index"
          class="pl-[18px]"
          :class="style.step"
        >
          <strong
            class="block"
            :class="style.action"
          >
            {{ step.action }}
          </strong>
          <span
            class="block mt-1"
            :class="style.why"
          >
            {{ step.why }}
          </span>
        </li>
      </ul>
    </Card>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

import style from "./ResultsNextSteps.module.scss";

defineProps({
  steps: {
    type: Array,
    required: true,
  },
});
</script>
