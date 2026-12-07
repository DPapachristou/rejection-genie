<template>
  <!-- The rejection email turns into an analysis. -->
  <div
    class="mt-16 px-10 py-14 mobile:px-[18px] mobile:py-8"
    :class="style.scene"
  >
    <div
      class="grid grid-cols-[1fr_120px_1fr] items-center gap-3 max-w-[980px] mx-auto mobile:grid-cols-1"
      :class="style.grid"
    >
      <Card
        as="article"
        variant="floating"
        class="p-6"
        :class="style.mail"
        aria-label="Example rejection email"
      >
        <div
          class="flex items-center gap-3 pb-3.5"
          :class="style.mailHead"
        >
          <span
            class="grid place-items-center w-9 h-9 shrink-0"
            :class="style.avatar"
            aria-hidden="true"
          >
            HR
          </span>
          <div>
            <strong>Talent Team</strong>
            <br />
            <span :class="style.muted">to me</span>
          </div>
        </div>
        <p
          class="mt-4 mb-2"
          :class="style.subject"
        >
          Your application for Frontend Developer
        </p>
        <p :class="style.mailText">
          Thank you for your time and interest. Unfortunately, we've decided to move forward with other candidates
          whose experience more closely matches our needs.
        </p>
        <span
          class="px-3.5 py-1.5"
          :class="style.stamp"
        >
          REJECTED
        </span>
      </Card>

      <svg
        class="w-full h-auto mobile:w-[90px] mobile:mx-auto"
        :class="style.path"
        viewBox="0 0 120 60"
        aria-hidden="true"
        focusable="false"
      >
        <path
          d="M4 40c14 0 14-22 30-22s14 26 30 26 14-26 30-26 12 10 20 10"
          fill="none"
          stroke="currentColor"
          stroke-width="3"
          stroke-linecap="round"
          stroke-dasharray="2 8"
        />
        <path
          d="M104 22l10 6-10 6"
          fill="none"
          stroke="currentColor"
          stroke-width="3"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>

      <Card
        as="article"
        variant="floating"
        class="p-6"
        aria-label="Example analysis"
      >
        <div class="flex items-center justify-between mb-3.5">
          <span :class="style.analysisTitle">What likely went wrong</span>
          <Chip>Example</Chip>
        </div>
        <ExampleReason
          v-for="(reason, index) in reasons"
          :key="reason.title"
          :number="index + 1"
          :title="reason.title"
          :text="reason.text"
        />
      </Card>
    </div>
  </div>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";
import Chip from "~/components/atoms/Chip.vue";
import ExampleReason from "~/components/molecules/Landing/ExampleReason.vue";

import style from "./HeroScene.module.scss";

const reasons = [
  {
    title: "Testing experience wasn't visible",
    text: "The role asked for unit testing, and your CV doesn't mention it.",
  },
  {
    title: "A stronger match on TypeScript",
    text: "\"More closely matches\" often means one specific skill was missing.",
  },
];
</script>
