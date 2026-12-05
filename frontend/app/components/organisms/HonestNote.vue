<template>
  <section class="py-24 mobile:py-16 border-t border-border">
    <div class="site-container grid grid-cols-[1.2fr_1fr] gap-12 items-start mobile:grid-cols-1 mobile:gap-10">
      <blockquote class="font-serif italic text-[clamp(28px,3.6vw,40px)] leading-[1.25]">
        We can't know the exact reason you were rejected. We can show you the most likely ones.
      </blockquote>
      <ul class="grid gap-[18px]">
        <li
          v-for="item in items"
          :key="item.title"
          class="pl-[18px] border-l-2 border-gold"
        >
          <strong class="block">{{ item.title }}</strong>
          <span class="text-muted">{{ item.text }}</span>
        </li>
      </ul>
    </div>
  </section>
</template>

<script setup>
const items = [
  { title: "No account needed", text: "Fill in the steps and get your answer straight away." },
  { title: "Your CV is not stored", text: "It's only used to generate your analysis." },
  { title: "Private results", text: "Each analysis has its own private link." },
];
</script>
