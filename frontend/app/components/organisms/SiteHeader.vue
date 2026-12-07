<template>
  <header :class="style.header">
    <div class="site-container flex items-center justify-center h-[60px]">
      <Wordmark
        to="/"
        size="sm"
      />
    </div>
  </header>
</template>

<script setup>
import Wordmark from "~/components/atoms/Wordmark.vue";

import style from "./SiteHeader.module.scss";
</script>
