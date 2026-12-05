<template>
  <div
    class="grid gap-10"
    :class="style.skeleton"
    role="status"
    aria-label="Loading your analysis"
  >
    <div>
      <div
        class="h-3.5 w-28"
        :class="style.line"
      />
      <div
        class="h-10 w-3/4 mt-4"
        :class="style.block"
      />
      <div class="flex gap-2 mt-5">
        <div
          class="h-7 w-32"
          :class="style.line"
        />
        <div
          class="h-7 w-28"
          :class="style.line"
        />
      </div>
    </div>

    <div class="grid gap-4">
      <div
        class="h-6 w-56"
        :class="style.line"
      />
      <Card
        v-for="n in 2"
        :key="n"
        class="flex gap-4 p-6 mobile:p-5"
      >
        <div
          class="w-9 h-9 shrink-0"
          :class="style.circle"
        />
        <div class="flex-1 grid gap-2.5 pt-1">
          <div
            class="h-5 w-1/2"
            :class="style.line"
          />
          <div
            class="h-4 w-full"
            :class="style.line"
          />
          <div
            class="h-4 w-5/6"
            :class="style.line"
          />
        </div>
      </Card>
    </div>
  </div>
</template>

<script setup>
import style from "./ResultsSkeleton.module.scss";
import Card from "~/components/atoms/Card/Card.vue";
</script>
