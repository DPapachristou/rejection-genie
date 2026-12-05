<template>
  <div
    class="grid gap-10 motion-safe:animate-pulse"
    role="status"
    aria-label="Loading your analysis"
  >
    <div>
      <div class="h-3.5 w-28 rounded-full bg-surface-2" />
      <div class="h-10 w-3/4 mt-4 rounded-control bg-surface-2" />
      <div class="flex gap-2 mt-5">
        <div class="h-7 w-32 rounded-full bg-surface-2" />
        <div class="h-7 w-28 rounded-full bg-surface-2" />
      </div>
    </div>

    <div class="grid gap-4">
      <div class="h-6 w-56 rounded-full bg-surface-2" />
      <Card
        v-for="n in 2"
        :key="n"
        class="flex gap-4 p-6 mobile:p-5"
      >
        <div class="w-9 h-9 shrink-0 rounded-full bg-surface-2" />
        <div class="flex-1 grid gap-2.5 pt-1">
          <div class="h-5 w-1/2 rounded-full bg-surface-2" />
          <div class="h-4 w-full rounded-full bg-surface-2" />
          <div class="h-4 w-5/6 rounded-full bg-surface-2" />
        </div>
      </Card>
    </div>
  </div>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";
</script>
