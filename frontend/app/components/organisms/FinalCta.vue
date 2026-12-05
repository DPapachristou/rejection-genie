<template>
  <section
    class="py-24 mobile:py-16"
    :class="style.section"
  >
    <div class="site-container">
      <Card
        class="flex items-center justify-between gap-8 p-12 mobile:flex-col mobile:items-start mobile:px-6 mobile:py-8"
      >
        <div>
          <h2 :class="style.title">Still wondering what happened?</h2>
          <p
            class="mt-2"
            :class="style.text"
          >
            It takes a few minutes to find out.
          </p>
        </div>
        <Button to="/wizard">Get your answer →</Button>
      </Card>
    </div>
  </section>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";

import style from "./FinalCta.module.scss";
</script>
