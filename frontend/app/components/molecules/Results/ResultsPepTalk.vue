<template>
  <blockquote
    class="pt-10"
    :class="style.quote"
  >
    {{ text }}
  </blockquote>
</template>

<script setup>
import style from "./ResultsPepTalk.module.scss";

defineProps({
  text: {
    type: String,
    required: true,
  },
});
</script>
