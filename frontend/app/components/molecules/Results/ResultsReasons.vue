<template>
  <section aria-labelledby="results-reasons">
    <h2
      id="results-reasons"
      class="mb-4"
      :class="style.title"
    >
      What likely went wrong
    </h2>
    <ol class="grid gap-4">
      <li
        v-for="(reason, index) in reasons"
        :key="index"
      >
        <!-- Desktop: the explanation sits under the title, indented past the number.
             Mobile: it spans the full card width, so narrow screens don't lose a column to the circle. -->
        <Card class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-4 p-6 mobile:p-5">
          <div
            class="grid place-items-center w-9 h-9 shrink-0"
            :class="style.number"
            aria-hidden="true"
          >
            {{ index + 1 }}
          </div>
          <h3
            class="self-center"
            :class="style.reasonTitle"
          >
            {{ reason.title }}
          </h3>
          <p
            class="col-start-2 mt-2 mobile:col-span-2 mobile:col-start-1 mobile:mt-3"
            :class="style.explanation"
          >
            {{ reason.explanation }}
          </p>
        </Card>
      </li>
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
