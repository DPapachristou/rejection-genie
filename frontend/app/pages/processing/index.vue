<template>
  <div class="w-full">
    <Processing />
  </div>
</template>

<script setup>
import Processing from '../../components/organisms/Processing/Processing.vue'

definePageMeta({ footer: 'compact' })

// Steps of the flow, not content: keep them out of search engines.
useSeoMeta({ robots: 'noindex, nofollow' })
</script>
