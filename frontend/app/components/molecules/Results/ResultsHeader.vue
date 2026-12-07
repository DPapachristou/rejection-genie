<template>
  <header>
    <Chip variant="accent">Your analysis</Chip>
    <h1
      class="mt-3.5"
      :class="style.title"
    >
      {{ title }}
    </h1>
    <ul
      v-if="tags.length"
      class="flex flex-wrap gap-2 mt-[18px]"
      aria-label="About this application"
    >
      <Chip
        v-for="tag in tags"
        :key="tag"
        as="li"
      >
        {{ tag }}
      </Chip>
    </ul>
  </header>
</template>

<script setup>
import Chip from "~/components/atoms/Chip.vue";

import style from "./ResultsHeader.module.scss";

const props = defineProps({
  context: {
    type: Object,
    default: null,
  },
});

const title = computed(() => props.context?.role || "Your rejection, explained");

const feedbackLabel = (feedback) => (feedback === "None" ? "No feedback" : `${feedback} feedback`);

const tags = computed(() => {
  const { stage, feedback } = props.context ?? {};
  return [stage, feedback && feedbackLabel(feedback)].filter(Boolean);
});
</script>
