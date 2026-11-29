<template>
  <component
    :is="to ? NuxtLink : 'span'"
    :to="to || undefined"
    :class="['font-bold tracking-[-0.01em]', size === 'sm' ? 'text-lg' : 'text-[22px]']"
  >
    <em class="font-serif font-normal text-[1.15em]">Rejection</em>Genie.
  </component>
</template>

<script setup>
defineProps({
  // When set, the wordmark links there (e.g. "/").
  to: {
    type: String,
    default: null,
  },
  size: {
    type: String,
    default: 'md',
    validator: (val) => ['md', 'sm'].includes(val),
  },
});

const NuxtLink = resolveComponent('NuxtLink');
</script>
