<template>
  <div class="w-full">
    <Error />
  </div>
</template>

<script setup>
import Error from '../components/organisms/Error.vue'

definePageMeta({ footer: 'compact' })

// Not content: keep it out of search engines.
useSeoMeta({ robots: 'noindex, nofollow' })

</script>
