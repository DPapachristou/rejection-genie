<template>
  <div class="site-container py-12 mobile:py-8">
    <Card
      class="w-full max-w-[560px] mx-auto px-10 py-12 mobile:px-6 mobile:py-10"
      :class="style.card"
    >
      <span :class="style.eyebrow">{{ copy.eyebrow }}</span>
      <h1
        class="mt-3"
        :class="style.title"
      >
        {{ copy.title }}
      </h1>
      <p
        class="mt-3"
        :class="style.text"
      >
        {{ copy.text }}
      </p>
      <Button
        to="/"
        class="mt-8"
      >
        Back to home
      </Button>
    </Card>
  </div>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";

import style from "./Error.module.scss";

const COPY = {
  rateLimited: {
    eyebrow: "Too many requests",
    title: "You've reached the limit for now",
    text: "You can run up to 5 analyses per hour. Please try again a bit later.",
  },
  error: {
    eyebrow: "Error",
    title: "Something went wrong",
    text: "Oops, something went wrong. Please try again.",
  },
};

const route = useRoute();
const isRateLimited = route.query.reason === "rate-limit";
const copy = isRateLimited ? COPY.rateLimited : COPY.error;
</script>
