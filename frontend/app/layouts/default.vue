<template>
  <!-- The only layout. Pages choose what they need with definePageMeta:
       - footer: 'full' (default), 'compact' (less padding, smaller wordmark) or false (no footer);
       - fitViewport: true for the wizard only. With `fit` (desktop and >= 720px tall) the page is exactly
         one viewport tall with no page scroll, and the wizard card scrolls inside. Otherwise (mobile or
         short desktop windows) the page scrolls normally. Responsive behavior stays in the CSS variants. -->
  <div :class="['flex flex-col min-h-dvh bg-bg text-text', fitViewport && 'fit:h-dvh fit:overflow-hidden']">
    <SiteHeader class="shrink-0" />
    <main
      :class="
        fitViewport
          ? 'flex-1 w-full py-8 fit:min-h-0 fit:py-6 dense:py-4 short:flex short:flex-col short:justify-center'
          : 'flex-1 w-full flex flex-col items-center justify-center'
      "
    >
      <slot />
    </main>
    <SiteFooter v-if="footer" :compact="footer === 'compact'" />
  </div>
</template>

<script setup>
import SiteHeader from '~/components/organisms/SiteHeader.vue';
import SiteFooter from '~/components/organisms/SiteFooter.vue';

const route = useRoute();

const footer = computed(() => route.meta.footer ?? 'full');
const fitViewport = computed(() => route.meta.fitViewport === true);
</script>
