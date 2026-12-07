<template>
  <section class="pt-[72px] mobile:pt-12">
    <div
      class="site-container"
      :class="style.hero"
    >
      <Chip variant="accent">No account needed. Takes about 3 minutes.</Chip>
      <h1
        class="max-w-[820px] mx-auto mt-[22px]"
        :class="style.title"
      >
        Got rejected?
        <br />
        <span :class="style.titleAccent">Find out why.</span>
      </h1>
      <p
        class="max-w-[560px] mx-auto mt-[22px]"
        :class="style.lead"
      >
        Recruiters went quiet. The genie didn't. Tell us about the job and how the process went, and get the most
        likely reasons, plus what to do next time.
      </p>
      <div class="flex flex-col items-center gap-3 mt-8">
        <Button to="/wizard">Summon the Genie →</Button>
        <span :class="style.note">We don't keep your CV. It's only used to write your analysis.</span>
      </div>

      <HeroScene />
    </div>
  </section>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import Chip from "~/components/atoms/Chip.vue";
import HeroScene from "~/components/molecules/Landing/HeroScene.vue";

import style from "./Hero.module.scss";
</script>
