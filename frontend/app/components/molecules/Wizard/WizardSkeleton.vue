<template>
  <div
    class="grid grid-cols-[240px_minmax(0,1fr)] gap-12 items-start short:items-center mobile:grid-cols-1 mobile:gap-6 fit:h-full fit:grid-rows-[minmax(0,1fr)] fit:items-center"
    :class="style.skeleton"
    role="status"
    aria-label="Loading the questions"
  >
    <div
      class="flex flex-col gap-1 p-3 self-start fit:self-center short:self-center mobile:flex-row mobile:justify-between mobile:gap-0 mobile:px-2 mobile:py-2.5"
      :class="style.progress"
    >
      <div
        v-for="n in 5"
        :key="n"
        class="flex items-center gap-3 px-3 py-2 dense:py-1 mobile:px-1.5 mobile:py-1"
      >
        <div
          class="w-9 h-9 shrink-0"
          :class="style.circle"
        />
        <div
          class="h-4 w-28 mobile:hidden"
          :class="style.line"
        />
      </div>
    </div>

    <div class="min-w-0">
      <div class="mb-6 desktop:mb-4 dense:mb-3">
        <div
          class="h-8 w-56"
          :class="style.block"
        />
        <div
          class="h-4 w-3/4 mt-3"
          :class="style.line"
        />
      </div>
      <Card class="p-7 mobile:p-5 desktop:p-5 dense:p-4">
        <div
          v-for="n in 4"
          :key="n"
          class="mb-3 dense:mb-2"
        >
          <div
            class="h-4 w-32 mb-2"
            :class="style.line"
          />
          <div
            class="h-11 dense:h-10"
            :class="style.block"
          />
        </div>
        <div
          class="flex justify-end mt-3 pt-6 desktop:mt-1 desktop:pt-4"
          :class="style.actions"
        >
          <div
            class="h-[52px] w-36"
            :class="style.block"
          />
        </div>
      </Card>
    </div>
  </div>
</template>

<script setup>
import style from "./WizardSkeleton.module.scss";
import Card from "~/components/atoms/Card/Card.vue";
</script>
