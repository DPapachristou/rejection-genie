<template>
  <div
    class="flex gap-3 py-3"
    :class="dividerClass"
  >
    <span
      class="grid place-items-center shrink-0 w-[26px] h-[26px]"
      :class="style.number"
      aria-hidden="true"
    >
      {{ number }}
    </span>
    <div>
      <strong
        class="block"
        :class="style.title"
      >
        {{ title }}
      </strong>
      <span :class="style.text">{{ text }}</span>
    </div>
  </div>
</template>

<script setup>
import style from "./ExampleReason.module.scss";

// One reason of an example analysis on the landing page.
const props = defineProps({
  number: {
    type: Number,
    required: true,
  },
  title: {
    type: String,
    required: true,
  },
  text: {
    type: String,
    required: true,
  },
  // A line above the reason, separating it from what comes before.
  divider: {
    type: Boolean,
    default: true,
  },
});

const dividerClass = computed(() => (props.divider ? style.divider : null));
</script>
