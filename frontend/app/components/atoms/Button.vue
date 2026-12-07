<template>
  <NuxtLink
    v-if="to"
    :to="to"
    :class="classes"
  >
    <slot />
  </NuxtLink>
  <a
    v-else-if="href"
    :href="href"
    :class="classes"
    @click="emit('click', $event)"
  >
    <slot />
  </a>
  <button
    v-else
    :type="type"
    :class="classes"
    :disabled="disabled"
    @click="handleClick"
  >
    <slot />
  </button>
</template>

<script setup>
import style from "./Button.module.scss";

const props = defineProps({
  variant: {
    type: String,
    default: "primary",
    validator: (val) => ["primary", "ghost"].includes(val),
  },
  size: {
    type: String,
    default: "md",
    validator: (val) => ["md", "sm"].includes(val),
  },
  to: {
    type: [String, Object],
    default: null,
  },
  href: {
    type: String,
    default: null,
  },
  type: {
    type: String,
    default: "button",
  },
  disabled: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(["click"]);

const variantClasses = {
  primary: style.primary,
  ghost: style.ghost,
};

const sizeClasses = {
  md: ["px-6 py-3.5", style.md],
  sm: ["px-4 py-[9px]", style.sm],
};

const classes = computed(() => [
  "inline-flex items-center justify-center gap-2",
  style.button,
  variantClasses[props.variant],
  sizeClasses[props.size],
  props.disabled && style.disabled,
]);

const handleClick = (event) => {
  if (!props.disabled) {
    emit("click", event);
  }
};
</script>
