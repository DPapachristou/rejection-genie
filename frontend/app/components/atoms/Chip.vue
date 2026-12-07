<template>
  <component
    :is="as"
    class="inline-flex items-center gap-1.5 px-3 py-[5px]"
    :class="[style.chip, variantClasses[variant]]"
  >
    <slot />
  </component>
</template>

<script setup>
import style from "./Chip.module.scss";

defineProps({
  as: {
    type: String,
    default: "span",
  },
  // neutral: white with a border (tags); accent: violet (labels above headings).
  variant: {
    type: String,
    default: "neutral",
    validator: (val) => ["neutral", "accent"].includes(val),
  },
});

const variantClasses = { neutral: style.neutral, accent: style.accent };
</script>
