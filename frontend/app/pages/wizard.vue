<template>
  <div class="site-container fit:h-full fit:flex fit:flex-col fit:justify-center">
    <Wizard />
  </div>
</template>

<script setup>
import Wizard from "~/components/organisms/Wizard.vue";

definePageMeta({ footer: false, fitViewport: true });

// Steps of the flow, not content: keep them out of search engines.
useSeoMeta({ robots: "noindex, nofollow" });
</script>
