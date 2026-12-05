<template>
  <section aria-labelledby="results-next-steps">
    <h2
      id="results-next-steps"
      class="mb-4 text-xl font-bold"
    >
      What you can do next
    </h2>
    <Card class="p-7 mobile:p-5">
      <ul class="grid gap-5">
        <li
          v-for="(step, index) in steps"
          :key="index"
          class="pl-[18px] border-l-2 border-gold"
        >
          <strong class="block font-semibold break-words">{{ step.action }}</strong>
          <span class="block mt-1 text-[15px] text-muted break-words">{{ step.why }}</span>
        </li>
      </ul>
    </Card>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

defineProps({
  steps: {
    type: Array,
    required: true,
  },
});
</script>
