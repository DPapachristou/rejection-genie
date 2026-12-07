<template>
  <component
    :is="tag"
    :to="linkTo"
    class="inline-flex items-center"
    :class="[style.logo, sizeClasses[size]]"
  >
    <Lamp :class="style.lamp" />
    Rejection Genie
  </component>
</template>

<script setup>
import Lamp from "~/components/atoms/Lamp.vue";

import style from "./Logo.module.scss";

const props = defineProps({
  to: {
    type: String,
    default: null,
  },
  // md: header; sm: footer.
  size: {
    type: String,
    default: "md",
    validator: (val) => ["md", "sm"].includes(val),
  },
});

const NuxtLink = resolveComponent("NuxtLink");

const sizeClasses = { sm: ["gap-2", style.sm], md: ["gap-2.5", style.md] };

const tag = computed(() => (props.to ? NuxtLink : "span"));
const linkTo = computed(() => props.to || undefined);
</script>
