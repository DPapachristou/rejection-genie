<template>
  <component
    :is="as"
    :class="[
      'bg-surface border border-gold-soft rounded-card',
      accent && 'border-t-[3px] border-t-gold',
    ]"
  >
    <slot />
  </component>
</template>

<script setup>
// Padding and layout are set by the caller, since they differ per use.
defineProps({
  as: {
    type: String,
    default: 'div',
  },
  // Gold top border, as on the "What you get" cards.
  accent: {
    type: Boolean,
    default: false,
  },
});
</script>
