<template>
  <div class="site-container py-12 mobile:py-8">
    <Card class="w-full max-w-[560px] mx-auto px-10 py-12 text-center mobile:px-6 mobile:py-10">
      <span class="eyebrow">{{ isRateLimited ? "Too many requests" : "Error" }}</span>
      <h1 class="mt-3 text-[clamp(24px,3vw,30px)] font-bold leading-[1.2] tracking-[-0.02em]">
        {{ isRateLimited ? "You've reached the limit for now" : "Something went wrong" }}
      </h1>
      <p
        v-if="isRateLimited"
        class="mt-3 text-muted"
      >
        You can run up to 5 analyses per hour. Please try again a bit later.
      </p>
      <p
        v-else
        class="mt-3 text-muted"
      >
        Oops, something went wrong. Please try again.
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

const route = useRoute();
const isRateLimited = route.query.reason === "rate-limit";
</script>
