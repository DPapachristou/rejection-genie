<template>
  <section
    class="p-9 mobile:p-6"
    :class="style.pep"
    aria-labelledby="results-pep-talk"
  >
    <Lamp :class="style.lamp" />
    <span
      id="results-pep-talk"
      :class="style.label"
    >
      From the genie
    </span>
    <p
      class="mt-2.5"
      :class="style.text"
    >
      {{ text }}
    </p>
  </section>
</template>

<script setup>
import Lamp from "~/components/atoms/Lamp.vue";

import style from "./ResultsPepTalk.module.scss";

defineProps({
  text: {
    type: String,
    required: true,
  },
});
</script>
