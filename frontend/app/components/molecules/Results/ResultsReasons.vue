<template>
  <section aria-labelledby="results-reasons">
    <h2
      id="results-reasons"
      class="mb-[18px]"
      :class="style.title"
    >
      What likely went wrong
    </h2>
    <ol class="grid gap-3.5">
      <Card
        v-for="(reason, index) in reasons"
        :key="index"
        as="li"
        class="flex gap-4 p-6 mobile:p-5"
      >
        <span
          class="grid place-items-center w-[34px] h-[34px] shrink-0"
          :class="style.number"
          aria-hidden="true"
        >
          {{ index + 1 }}
        </span>
        <div class="min-w-0">
          <h3 :class="style.reasonTitle">{{ reason.title }}</h3>
          <p
            class="mt-1.5"
            :class="style.explanation"
          >
            {{ reason.explanation }}
          </p>
        </div>
      </Card>
    </ol>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

import style from "./ResultsReasons.module.scss";

defineProps({
  reasons: {
    type: Array,
    required: true,
  },
});
</script>
