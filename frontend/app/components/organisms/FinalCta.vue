<template>
  <section class="py-24 mobile:py-16 border-t border-border">
    <div class="site-container">
      <Card
        class="flex items-center justify-between gap-8 p-12 mobile:flex-col mobile:items-start mobile:px-6 mobile:py-8"
      >
        <div>
          <h2 class="text-[clamp(26px,3.4vw,34px)] font-bold leading-[1.2] tracking-[-0.02em]">
            Still wondering what happened?
          </h2>
          <p class="mt-2 text-muted">It takes a few minutes to find out.</p>
        </div>
        <Button to="/wizard">Get your answer &rarr;</Button>
      </Card>
    </div>
  </section>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import Card from "~/components/atoms/Card/Card.vue";
</script>
