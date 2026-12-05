<template>
  <!-- flex-1: start at the top instead of the compact layout's vertical centering,
       so the content doesn't jump down→up when the skeleton is replaced. -->
  <div class="w-full flex-1">
    <Results />
  </div>
</template>

<script setup>
import Results from '../../components/organisms/Results.vue'

definePageMeta({ layout: 'compact' })

// Results are personal: keep them out of search engines.
useSeoMeta({ robots: 'noindex, nofollow' })
</script>
