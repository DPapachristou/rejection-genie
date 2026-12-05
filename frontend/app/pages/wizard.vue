<template>
  <div class="site-container fit:h-full">
    <Wizard />
  </div>
</template>

<script setup>
import Wizard from "~/components/organisms/Wizard.vue";

definePageMeta({ footer: false, fitViewport: true });
</script>
