<template>
  <component
    :is="to ? NuxtLink : 'span'"
    :to="to || undefined"
    class="text-[22px] font-bold tracking-[-0.01em]"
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
});

const NuxtLink = resolveComponent('NuxtLink');
</script>
