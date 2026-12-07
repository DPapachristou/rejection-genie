<template>
  <component
    :is="as"
    class="flex gap-3.5"
    :class="[style.item, sizeClasses[size]]"
  >
    <span
      class="grid place-items-center shrink-0 w-7 h-7"
      :class="style.arrow"
      aria-hidden="true"
    >
      →
    </span>
    <div class="min-w-0">
      <strong
        class="block"
        :class="style.title"
      >
        {{ title }}
      </strong>
      <span :class="style.text">{{ text }}</span>
    </div>
  </component>
</template>

<script setup>
import style from "./ArrowItem.module.scss";

// A to-do with an arrow marker: the next steps of an analysis, and their example on the landing page.
defineProps({
  as: {
    type: String,
    default: "div",
  },
  title: {
    type: String,
    required: true,
  },
  text: {
    type: String,
    required: true,
  },
  // sm: the landing page's example; md: the results page.
  size: {
    type: String,
    default: "md",
    validator: (val) => ["sm", "md"].includes(val),
  },
});

const sizeClasses = { sm: ["p-4", style.sm], md: ["px-5 py-[18px]", style.md] };
</script>
