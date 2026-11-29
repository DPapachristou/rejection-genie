<template>
  <div class="flex flex-col min-h-dvh bg-bg text-text">
    <SiteHeader />
    <main class="flex-1 w-full flex flex-col items-center justify-center">
      <slot />
    </main>
    <SiteFooter />
  </div>
</template>

<script setup>
import SiteHeader from '~/components/organisms/SiteHeader.vue';
import SiteFooter from '~/components/organisms/SiteFooter.vue';
</script>
