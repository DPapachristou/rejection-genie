<template>
  <!-- Step 3's illustration: next steps, with arrow markers. -->
  <ul class="grid gap-3">
    <ArrowItem
      v-for="item in nextSteps"
      :key="item.title"
      as="li"
      :title="item.title"
      :text="item.text"
      size="sm"
    />
  </ul>
</template>

<script setup>
import ArrowItem from "~/components/molecules/ArrowItem.vue";

const nextSteps = [
  { title: "Add one project with unit tests", text: "So the skill they asked for is easy to spot." },
  { title: "Prepare two debugging stories", text: "Technical rounds love a real production bug." },
  { title: "Ask for feedback, politely", text: "A short email a few days later often gets an answer." },
];
</script>
