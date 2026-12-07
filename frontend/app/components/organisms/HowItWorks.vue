<template>
  <section
    id="how"
    class="py-24 mobile:py-16"
    :class="style.section"
  >
    <div class="site-container">
      <div class="max-w-[560px] mb-12">
        <span :class="style.eyebrow">How it works</span>
        <h2
          class="mt-2.5"
          :class="style.title"
        >
          From silence to clear answers in three steps
        </h2>
      </div>

      <div class="grid grid-cols-3 gap-6 mobile:grid-cols-1 mobile:gap-4">
        <Card
          v-for="(step, index) in steps"
          :key="step.title"
          class="p-7"
        >
          <div
            class="grid place-items-center w-9 h-9 mb-5"
            :class="style.number"
          >
            {{ index + 1 }}
          </div>
          <h3
            class="mb-2"
            :class="style.cardTitle"
          >
            {{ step.title }}
          </h3>
          <p :class="style.text">{{ step.text }}</p>
        </Card>
      </div>
    </div>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

import style from "./HowItWorks.module.scss";

const steps = [
  {
    title: "Share the details",
    text: "The role, the hiring stages you went through, any feedback, or no feedback at all. Add your CV if you like.",
  },
  {
    title: "We analyze it",
    text: "Your answers are compared against the role and the stage you reached, to find the most likely reasons.",
  },
  {
    title: "Get your answer",
    text: "A clear, honest breakdown with concrete steps you can take before your next application.",
  },
];
</script>
