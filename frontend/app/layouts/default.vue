<template>
  <div :class="rootClasses">
    <SiteHeader class="shrink-0" />
    <main :class="mainClasses">
      <slot />
    </main>
    <SiteFooter
      v-if="footer"
      :compact="isCompactFooter"
    />
  </div>
</template>

<script setup>
import SiteHeader from "~/components/organisms/SiteHeader.vue";
import SiteFooter from "~/components/organisms/SiteFooter.vue";

import style from "./default.module.scss";

const route = useRoute();

const footer = computed(() => route.meta.footer ?? "full");
const isCompactFooter = computed(() => footer.value === "compact");
const fitViewport = computed(() => route.meta.fitViewport === true);

const MAIN_CLASSES = {
  fitViewport: "flex-1 w-full pt-6 pb-12 desktop:pt-12 desktop:pb-[72px] fit:min-h-0 fit:py-6 short:py-8 dense:py-4 short:flex short:flex-col short:justify-center",
  centered: "flex-1 w-full flex flex-col items-center justify-center",
};

const rootClasses = computed(() => [
  "flex flex-col min-h-dvh",
  style.layout,
  fitViewport.value && ["fit:h-dvh", style.fitViewport],
]);
const mainClasses = computed(() => (fitViewport.value ? MAIN_CLASSES.fitViewport : MAIN_CLASSES.centered));
</script>
