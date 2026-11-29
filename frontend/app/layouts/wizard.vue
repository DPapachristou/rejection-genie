<template>
  <!-- No footer here, to leave room for the form.
       fit (desktop and >= 720px tall): exactly one viewport tall, no page scroll; the wizard card scrolls inside.
       Otherwise (mobile or short desktop windows): normal page scrolling. -->
  <div class="flex flex-col min-h-dvh bg-bg text-text fit:h-dvh fit:overflow-hidden">
    <SiteHeader class="shrink-0" />
    <main class="flex-1 w-full py-8 fit:min-h-0 fit:py-6 dense:py-4 short:flex short:flex-col short:justify-center">
      <slot />
    </main>
  </div>
</template>

<script setup>
import SiteHeader from '~/components/organisms/SiteHeader.vue';
</script>
