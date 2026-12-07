<template>
  <!-- The genie's lamp, in the current text color. Decorative by default (next to a label or as
       a background shape); pass `label` when it stands alone and means something. -->
  <svg
    viewBox="0 0 64 64"
    focusable="false"
    :role="a11y.role"
    :aria-label="a11y.label"
    :aria-hidden="a11y.hidden"
  >
    <path
      d="M10 40c6 0 10-4 18-4h14c6 0 8-6 14-6 3 0 4 2 4 4-6 0-7 6-12 10-3 3-8 5-14 5H24c-6 0-11-4-14-9Z"
      fill="currentColor"
    />
    <path
      d="M26 36c0-5 4-8 9-8s9 3 9 8"
      fill="currentColor"
    />
    <rect
      x="32"
      y="22"
      width="6"
      height="6"
      rx="3"
      fill="currentColor"
    />
    <path
      d="M24 52h22"
      stroke="currentColor"
      stroke-width="4"
      stroke-linecap="round"
    />
    <path
      :class="smokeClass"
      d="M58 30c2-6-4-9-2-15 1-3 4-4 4-7"
      stroke="currentColor"
      stroke-width="2.5"
      fill="none"
      stroke-linecap="round"
      opacity="0.6"
    />
  </svg>
</template>

<script setup>
const props = defineProps({
  // Accessible name. Empty: decorative, hidden from screen readers.
  label: {
    type: String,
    default: "",
  },
  // Extra class on the smoke wisp, for animating it (the processing page).
  smokeClass: {
    type: [String, Array, Object],
    default: null,
  },
});

const a11y = computed(() =>
  props.label
    ? { role: "img", label: props.label, hidden: undefined }
    : { role: undefined, label: undefined, hidden: "true" },
);
</script>
