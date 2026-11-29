<template>
  <!-- Analyses saved before structured output are free-form markdown. -->
  <Card class="p-7 mobile:p-5">
    <div
      class="prose prose-invert max-w-none break-words prose-headings:text-text prose-strong:text-text prose-p:text-muted prose-li:text-muted prose-li:marker:text-gold prose-a:text-gold"
      v-html="html"
    />
  </Card>
</template>

<script setup>
import { marked } from 'marked';
import DOMPurify from 'dompurify';
import Card from '~/components/atoms/Card/Card.vue';

const props = defineProps({
  markdown: {
    type: String,
    required: true,
  },
});

// Rendered on the client only (the results page fetches in onMounted), where DOMPurify has a DOM.
const html = computed(() => DOMPurify.sanitize(marked(props.markdown)));
</script>
