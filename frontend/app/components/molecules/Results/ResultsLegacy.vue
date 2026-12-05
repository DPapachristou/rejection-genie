<template>
  <!-- Analyses saved before structured output are free-form markdown. -->
  <Card class="p-7 mobile:p-5">
    <!-- Exception to the layout-only rule: `prose` (@tailwindcss/typography) styles any markdown element
         the old analyses may contain. See CONVENTIONS.md. -->
    <div
      class="prose prose-invert max-w-none prose-headings:text-text prose-strong:text-text prose-p:text-muted prose-li:text-muted prose-li:marker:text-gold prose-a:text-gold"
      :class="style.content"
      v-html="html"
    />
  </Card>
</template>

<script setup>
import { marked } from "marked";
import DOMPurify from "dompurify";
import Card from "~/components/atoms/Card/Card.vue";

import style from "./ResultsLegacy.module.scss";

const props = defineProps({
  markdown: {
    type: String,
    required: true,
  },
});

const html = computed(() => DOMPurify.sanitize(marked(props.markdown)));
</script>
