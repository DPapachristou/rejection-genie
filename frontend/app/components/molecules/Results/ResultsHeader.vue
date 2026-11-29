<template>
  <header>
    <span class="eyebrow">Your analysis</span>
    <h1 class="mt-3 text-[clamp(30px,4.5vw,44px)] font-bold leading-[1.15] tracking-[-0.02em] break-words">
      {{ context?.role || 'Your rejection, explained' }}
    </h1>
    <ul v-if="tags.length" class="flex flex-wrap gap-2 mt-5" aria-label="About this application">
      <li
        v-for="tag in tags"
        :key="tag"
        class="px-2.5 py-1 border border-border rounded-full text-[13px] text-muted"
      >
        {{ tag }}
      </li>
    </ul>
  </header>
</template>

<script setup>
// Same tags as the hero's example card: stage reached and feedback.
const props = defineProps({
  // { role, stage, feedback } from the API.
  context: {
    type: Object,
    default: null,
  },
});

const feedbackLabel = (feedback) => (feedback === 'None' ? 'No feedback' : `${feedback} feedback`);

const tags = computed(() => {
  const { stage, feedback } = props.context ?? {};
  return [stage, feedback && feedbackLabel(feedback)].filter(Boolean);
});
</script>
