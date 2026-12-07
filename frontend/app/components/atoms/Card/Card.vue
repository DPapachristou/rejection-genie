<template>
  <component
    :is="as"
    :class="[style.card, variantClasses[variant]]"
  >
    <slot />
  </component>
</template>

<script setup>
import style from "./Card.module.scss";

defineProps({
  as: {
    type: String,
    default: "div",
  },
  // bordered: white with a thin border (result cards, messages);
  // raised: larger radius and a soft shadow (the wizard's form, processing and error cards);
  // floating: shadow, no border (cards on the colored example scene);
  // panel: page background color (the landing page's illustrations).
  variant: {
    type: String,
    default: "bordered",
    validator: (val) => ["bordered", "raised", "floating", "panel"].includes(val),
  },
});

const variantClasses = {
  bordered: style.bordered,
  raised: style.raised,
  floating: style.floating,
  panel: style.panel,
};
</script>
