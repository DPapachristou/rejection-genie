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
    validator: (val) => ["primary", "ghost", "light"].includes(val),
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

// primary: accent; ghost: outlined; light: white, for the accent background of the final call to action.
const variantClasses = {
  primary: style.primary,
  ghost: style.ghost,
  light: style.light,
};

const classes = computed(() => [
  "inline-flex items-center justify-center gap-2 px-[20.5px] py-[12.5px]",
  style.button,
  variantClasses[props.variant],
  props.disabled && style.disabled,
]);

const handleClick = (event) => {
  if (!props.disabled) {
    emit("click", event);
  }
};
</script>
