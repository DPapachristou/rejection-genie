<template>
  <component
    :is="tag"
    :to="linkTo"
    :class="[style.wordmark, sizeClasses[size]]"
  >
    <em :class="style.accent">Rejection</em>
    Genie.
  </component>
</template>

<script setup>
import style from "./Wordmark.module.scss";

const props = defineProps({
  to: {
    type: String,
    default: null,
  },
  size: {
    type: String,
    default: "md",
    validator: (val) => ["md", "sm"].includes(val),
  },
});

const NuxtLink = resolveComponent("NuxtLink");

const sizeClasses = { sm: style.sm, md: style.md };

const tag = computed(() => (props.to ? NuxtLink : "span"));
const linkTo = computed(() => props.to || undefined);
</script>
