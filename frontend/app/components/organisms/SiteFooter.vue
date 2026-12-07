<template>
  <footer :class="[style.footer, variant.footer]">
    <div
      class="site-container flex items-center justify-between mobile:flex-col"
      :class="[style.row, variant.row]"
    >
      <Wordmark :size="variant.wordmark" />
      <span :class="style.copyright">© RejectionGenie 2026</span>
    </div>
  </footer>
</template>

<script setup>
import Wordmark from "~/components/atoms/Wordmark.vue";

import style from "./SiteFooter.module.scss";

const props = defineProps({
  compact: {
    type: Boolean,
    default: false,
  },
});

// Layout classes and wordmark size for the full and the compact footer.
const VARIANTS = {
  full: { footer: "py-8", row: "mobile:gap-3", wordmark: "md" },
  compact: { footer: "py-4", row: "mobile:gap-1.5", wordmark: "sm" },
};

const variant = computed(() => (props.compact ? VARIANTS.compact : VARIANTS.full));
</script>
