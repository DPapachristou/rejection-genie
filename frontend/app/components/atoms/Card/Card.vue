<template>
  <component
    :is="as"
    :class="['bg-surface border border-gold-soft rounded-card', accent && 'border-t-[3px] border-t-gold']"
  >
    <slot />
  </component>
</template>

<script setup>
defineProps({
  as: {
    type: String,
    default: "div",
  },
  accent: {
    type: Boolean,
    default: false,
  },
});
</script>
