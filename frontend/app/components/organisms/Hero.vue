<template>
  <section class="py-24 mobile:py-16">
    <div class="site-container grid grid-cols-[1.05fr_1fr] gap-16 items-center mobile:grid-cols-1 mobile:gap-10">
      <div>
        <span :class="style.eyebrow">Job rejection analysis</span>
        <h1
          class="mt-4"
          :class="style.title"
        >
          Rejected?
          <br />
          Find out
          <em :class="style.titleAccent">why.</em>
        </h1>
        <p
          class="mt-6 max-w-[480px]"
          :class="style.lead"
        >
          Tell us about the role and how the hiring process went. Get the most likely reasons you didn't get the offer,
          and what to do differently next time.
        </p>
        <div class="flex flex-wrap gap-3 mt-9">
          <Button to="/wizard">Get your answer →</Button>
          <Button
            href="#how"
            variant="ghost"
            @click="scrollToHow"
          >
            How it works
          </Button>
        </div>
        <p
          class="mt-5"
          :class="style.note"
        >
          No account needed. 5 short steps.
        </p>
      </div>

      <Card
        as="article"
        class="p-7"
        :class="style.example"
        aria-label="Example analysis"
      >
        <div class="flex items-center justify-between mb-[18px]">
          <span :class="style.exampleTitle">Your analysis</span>
          <span :class="style.eyebrow">Example</span>
        </div>
        <div class="flex flex-wrap gap-2 mb-6">
          <span
            v-for="tag in tags"
            :key="tag"
            class="px-2.5 py-1"
            :class="style.tag"
          >
            {{ tag }}
          </span>
        </div>

        <div>
          <h3
            class="mb-2"
            :class="style.exampleHeading"
          >
            What likely went wrong
          </h3>
          <p :class="style.exampleText">
            You reached the technical round, so your CV did its job. The role asked for strong TypeScript and testing
            experience, and neither shows up clearly in what you shared.
          </p>
        </div>

        <div
          class="mt-5 pt-5"
          :class="style.divider"
        >
          <h3
            class="mb-2"
            :class="style.exampleHeading"
          >
            What you can do next
          </h3>
          <ul
            class="pl-[18px]"
            :class="style.list"
          >
            <li
              v-for="item in nextSteps"
              :key="item"
            >
              {{ item }}
            </li>
          </ul>
        </div>
      </Card>
    </div>
  </section>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";

import style from "./Hero.module.scss";

const scrollToHow = (event) => {
  if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
    return;
  }

  const target = document.getElementById("how");
  if (!target) {
    return;
  }

  event.preventDefault();
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
};

const tags = ["Frontend Developer", "Technical interview", "No feedback"];

const nextSteps = [
  "Add one project with typed components and unit tests.",
  "Prepare two short stories about debugging in production.",
  "Ask for feedback politely. It often works after a few days.",
];
</script>
