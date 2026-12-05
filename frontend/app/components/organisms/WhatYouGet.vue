<template>
  <section
    class="py-24 mobile:py-16"
    :class="style.section"
  >
    <div class="site-container">
      <div class="max-w-[560px] mb-12">
        <span :class="style.eyebrow">What you get</span>
        <h2
          class="mt-2.5"
          :class="style.title"
        >
          Straight answers, not generic advice
        </h2>
      </div>

      <div class="grid grid-cols-3 gap-6 mobile:grid-cols-1 mobile:gap-4">
        <Card
          v-for="output in outputs"
          :key="output.title"
          accent
          class="p-7"
        >
          <h3
            class="mb-2"
            :class="style.cardTitle"
          >
            {{ output.title }}
          </h3>
          <p :class="style.text">{{ output.text }}</p>
        </Card>
      </div>
    </div>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";

import style from "./WhatYouGet.module.scss";

const outputs = [
  {
    title: "What likely went wrong",
    text: "The most probable reasons, based on the stage you reached and the role's requirements.",
  },
  {
    title: "What to do next",
    text: "Specific actions for your CV, your preparation and your next interviews.",
  },
  {
    title: "A reality check",
    text: "Rejection is part of the process. A short reminder of what you did well, to keep going.",
  },
];
</script>
