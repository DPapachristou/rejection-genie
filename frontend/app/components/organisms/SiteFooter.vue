<template>
  <footer :class="variant.footer">
    <div
      class="site-container flex items-center justify-between mobile:flex-col mobile:gap-2"
      :class="style.row"
    >
      <Logo
        to="/"
        size="sm"
      />
      <span>© Rejection Genie 2026</span>
    </div>
  </footer>
</template>

<script setup>
import Logo from "~/components/atoms/Logo.vue";

import style from "./SiteFooter.module.scss";

const props = defineProps({
  compact: {
    type: Boolean,
    default: false,
  },
});

// The full footer has the mockups' spacing; the compact one (processing, error and results pages) less.
const VARIANTS = {
  full: { footer: "py-10" },
  compact: { footer: "py-6" },
};

const variant = computed(() => (props.compact ? VARIANTS.compact : VARIANTS.full));
</script>
