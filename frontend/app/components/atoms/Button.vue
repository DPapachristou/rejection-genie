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
const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (val) => ['primary', 'ghost'].includes(val),
  },
  size: {
    type: String,
    default: 'md',
    validator: (val) => ['md', 'sm'].includes(val),
  },
  // When set, renders a NuxtLink instead of a <button>.
  to: {
    type: [String, Object],
    default: null,
  },
  // When set (and `to` is not), renders a plain <a>, e.g. for in-page anchors like "#how"
  // that the router shouldn't handle. Its click is emitted so the caller can enhance it.
  href: {
    type: String,
    default: null,
  },
  type: {
    type: String,
    default: 'button',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['click']);

const variantClasses = {
  primary: 'bg-gold text-on-gold hover:bg-gold-hover',
  ghost: 'border border-border text-text hover:border-gold',
};

const sizeClasses = {
  md: 'px-6 py-3.5 text-[15px]',
  sm: 'px-4 py-[9px] text-sm',
};

const classes = computed(() => [
  'inline-flex items-center justify-center gap-2 rounded-control font-semibold leading-[1.6] whitespace-nowrap cursor-pointer transition-colors duration-150',
  'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold',
  variantClasses[props.variant],
  sizeClasses[props.size],
  props.disabled && 'opacity-50 cursor-not-allowed pointer-events-none',
]);

const handleClick = (event) => {
  if (!props.disabled) {
    emit('click', event);
  }
};
</script>
