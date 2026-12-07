<template>
  <div
    class="grid grid-cols-[260px_minmax(0,1fr)] gap-12 items-start mobile:grid-cols-1 mobile:gap-5 fit:max-h-full fit:grid-rows-[minmax(0,auto)]"
    :class="style.skeleton"
    role="status"
    aria-label="Loading the questions"
  >
    <div
      class="p-5"
      :class="style.progress"
    >
      <div
        class="h-4 w-24 mb-3"
        :class="style.line"
      />
      <div
        class="h-1.5 mb-[18px] mobile:mb-0"
        :class="style.line"
      />
      <div class="grid gap-1 mobile:hidden">
        <div
          v-for="n in 5"
          :key="n"
          class="flex items-center gap-3 px-3 py-2.5 dense:py-1.5"
        >
          <div
            class="w-[26px] h-[26px] shrink-0"
            :class="style.line"
          />
          <div
            class="h-4 w-28"
            :class="style.line"
          />
        </div>
      </div>
    </div>

    <Card
      variant="raised"
      class="min-w-0 p-10 mobile:px-5 mobile:py-6 dense:p-6"
    >
      <div
        class="h-[30px] w-32"
        :class="style.line"
      />
      <div
        class="h-10 w-2/3 mt-3.5 dense:mt-2"
        :class="style.block"
      />
      <div
        class="h-4 w-3/4 mt-4 dense:mt-2"
        :class="style.line"
      />
      <div class="grid gap-5 mt-8 desktop:grid-cols-2 dense:mt-4 dense:gap-x-4 dense:gap-y-3">
        <div
          v-for="n in 4"
          :key="n"
        >
          <div
            class="h-4 w-32 mb-2"
            :class="style.line"
          />
          <div
            class="h-12 dense:h-11"
            :class="style.block"
          />
        </div>
      </div>
      <div
        class="flex justify-end mt-9 pt-6 dense:mt-4 dense:pt-4"
        :class="style.actions"
      >
        <div
          class="h-[55px] w-40 mobile:w-full"
          :class="style.block"
        />
      </div>
    </Card>
  </div>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

import style from "./WizardSkeleton.module.scss";
</script>
