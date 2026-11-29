<template>
  <!-- Same serif italic quote as HonestNote, a little smaller for a reading column. -->
  <blockquote class="pt-10 border-t border-border font-serif italic text-[clamp(24px,3vw,32px)] leading-[1.3] break-words">
    {{ text }}
  </blockquote>
</template>

<script setup>
defineProps({
  text: {
    type: String,
    required: true,
  },
});
</script>
