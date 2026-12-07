<template>
  <div
    class="grid gap-12 mobile:gap-9"
    :class="style.skeleton"
    role="status"
    aria-label="Loading your analysis"
  >
    <div>
      <div
        class="h-[30px] w-32"
        :class="style.line"
      />
      <div
        class="h-12 w-3/4 mt-3.5"
        :class="style.block"
      />
      <div class="flex gap-2 mt-[18px]">
        <div
          class="h-[34px] w-48"
          :class="style.line"
        />
        <div
          class="h-[34px] w-28"
          :class="style.line"
        />
      </div>
    </div>

    <div>
      <div
        class="h-7 w-64 mb-[18px]"
        :class="style.block"
      />
      <div class="grid gap-3.5">
        <Card
          v-for="n in 2"
          :key="n"
          class="flex gap-4 p-6 mobile:p-5"
        >
          <div
            class="w-[34px] h-[34px] shrink-0"
            :class="style.square"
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
  </div>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

import style from "./ResultsSkeleton.module.scss";
</script>
