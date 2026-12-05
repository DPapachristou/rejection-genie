<template>
  <section
    class="py-24 mobile:py-16"
    :class="style.section"
  >
    <div class="site-container grid grid-cols-[1.2fr_1fr] gap-12 items-start mobile:grid-cols-1 mobile:gap-10">
      <blockquote :class="style.quote">
        We can't know the exact reason you were rejected. We can show you the most likely ones.
      </blockquote>
      <ul class="grid gap-[18px]">
        <li
          v-for="item in items"
          :key="item.title"
          class="pl-[18px]"
          :class="style.item"
        >
          <strong class="block">{{ item.title }}</strong>
          <span :class="style.text">{{ item.text }}</span>
        </li>
      </ul>
    </div>
  </section>
</template>

<script setup>
import style from "./HonestNote.module.scss";

const items = [
  { title: "No account needed", text: "Fill in the steps and get your answer straight away." },
  { title: "Your CV is not stored", text: "It's only used to generate your analysis." },
  { title: "Private results", text: "Each analysis has its own private link." },
];
</script>
