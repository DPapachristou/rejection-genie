<template>
  <div class="w-full flex-1">
    <Results />
  </div>
</template>

<script setup>
import Results from "../../components/organisms/Results.vue";

definePageMeta({ footer: "compact" });

// Results are personal: keep them out of search engines.
useSeoMeta({ robots: "noindex, nofollow" });
</script>
