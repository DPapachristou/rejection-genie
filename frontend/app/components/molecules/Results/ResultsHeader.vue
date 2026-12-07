<template>
  <header>
    <span :class="style.eyebrow">Your analysis</span>
    <h1
      class="mt-3"
      :class="style.title"
    >
      {{ title }}
    </h1>
    <ul
      v-if="tags.length"
      class="flex flex-wrap gap-2 mt-5"
      aria-label="About this application"
    >
      <li
        v-for="tag in tags"
        :key="tag"
        class="px-2.5 py-1"
        :class="style.tag"
      >
        {{ tag }}
      </li>
    </ul>
  </header>
</template>

<script setup>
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
