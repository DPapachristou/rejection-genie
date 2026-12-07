<template>
  <component
    :is="as"
    :class="classes"
  >
    <slot />
  </component>
</template>

<script setup>
import style from "./Card.module.scss";

const props = defineProps({
  as: {
    type: String,
    default: "div",
  },
  accent: {
    type: Boolean,
    default: false,
  },
});

const classes = computed(() => [style.card, props.accent && style.accent]);
</script>
