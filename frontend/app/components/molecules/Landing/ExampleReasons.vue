<template>
  <!-- Step 2's illustration: the reasons of an analysis. -->
  <Card
    as="article"
    class="p-6"
    aria-label="Example reasons"
  >
    <ExampleReason
      v-for="reason in reasons"
      :key="reason.title"
      :number="reason.number"
      :title="reason.title"
      :text="reason.text"
      :divider="reason.divider"
      :class="reason.class"
    />
  </Card>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";
import ExampleReason from "~/components/molecules/Landing/ExampleReason.vue";

// The first reason sits at the top of the card: no line or space above it.
const reasons = [
  {
    number: 1,
    title: "You stopped at the technical test",
    text: "Your CV got you in. The test is where the gap showed.",
    divider: false,
    class: "pt-0",
  },
  {
    number: 2,
    title: "No feedback isn't no information",
    text: "Silence after a test usually points to one or two missing skills.",
    divider: true,
    class: null,
  },
];
</script>
