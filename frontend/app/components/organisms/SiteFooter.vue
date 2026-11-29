<template>
  <footer :class="['border-t border-border', compact ? 'py-4' : 'py-8']">
    <div
      class="site-container flex items-center justify-between text-sm mobile:flex-col mobile:text-center"
      :class="compact ? 'mobile:gap-1.5' : 'mobile:gap-3'"
    >
      <Wordmark :size="compact ? 'sm' : 'md'" />
      <span class="text-muted">&copy; RejectionGenie 2026</span>
    </div>
  </footer>
</template>

<script setup>
import Wordmark from '~/components/atoms/Wordmark.vue';

defineProps({
  // Less vertical padding and a smaller wordmark, for short single-card pages.
  compact: {
    type: Boolean,
    default: false,
  },
});
</script>
