<template>
  <section class="pb-28 mobile:pb-[72px]">
    <div class="site-container">
      <div
        class="flex items-center justify-between gap-8 p-16 mobile:flex-col mobile:items-start mobile:px-7 mobile:py-10"
        :class="style.cta"
      >
        <Lamp :class="style.lamp" />
        <div :class="style.content">
          <h2 :class="style.title">Still wondering what happened?</h2>
          <p
            class="mt-2.5"
            :class="style.text"
          >
            Three wishes not included. One honest answer is.
          </p>
        </div>
        <Button
          to="/wizard"
          variant="light"
          class="shrink-0"
          :class="style.content"
        >
          Summon the Genie →
        </Button>
      </div>
    </div>
  </section>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import Lamp from "~/components/atoms/Lamp.vue";

import style from "./FinalCta.module.scss";
</script>
