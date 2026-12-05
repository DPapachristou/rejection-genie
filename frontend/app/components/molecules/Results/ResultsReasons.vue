<template>
  <section aria-labelledby="results-reasons">
    <h2
      id="results-reasons"
      class="mb-4 text-xl font-bold"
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
            class="grid place-items-center w-9 h-9 shrink-0 border-[1.5px] border-gold rounded-full text-gold text-[15px] font-semibold"
            aria-hidden="true"
          >
            {{ index + 1 }}
          </div>
          <h3 class="self-center text-lg font-bold leading-snug break-words">{{ reason.title }}</h3>
          <p class="col-start-2 mt-2 text-muted break-words mobile:col-span-2 mobile:col-start-1 mobile:mt-3">
            {{ reason.explanation }}
          </p>
        </Card>
      </li>
    </ol>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

defineProps({
  reasons: {
    type: Array,
    required: true,
  },
});
</script>
