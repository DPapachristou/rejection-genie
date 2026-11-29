<template>
  <footer class="border-t border-border py-8">
    <div
      class="site-container flex items-center justify-between text-sm mobile:flex-col mobile:gap-3 mobile:text-center"
    >
      <Wordmark />
      <span class="text-muted">&copy; RejectionGenie 2026</span>
    </div>
  </footer>
</template>

<script setup>
import Wordmark from '~/components/atoms/Wordmark.vue';
</script>
