<template>
  <section
    id="how"
    class="py-28 mobile:py-[72px]"
    :class="style.section"
  >
    <div class="site-container grid gap-24 mobile:gap-16">
      <div
        v-for="row in rows"
        :key="row.chip"
        class="grid grid-cols-2 items-center gap-[72px] mobile:grid-cols-1 mobile:gap-8"
      >
        <div :class="row.textClass">
          <Chip variant="accent">{{ row.chip }}</Chip>
          <h2
            class="mt-4"
            :class="style.title"
          >
            {{ row.title }}
          </h2>
          <p
            class="max-w-[440px] mt-4"
            :class="style.text"
          >
            {{ row.text }}
          </p>
        </div>

        <Card
          variant="panel"
          class="p-8 mobile:p-5"
        >
          <component :is="row.panel" />
        </Card>
      </div>
    </div>
  </section>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";
import Chip from "~/components/atoms/Chip.vue";
import ExampleNextSteps from "~/components/molecules/Landing/ExampleNextSteps.vue";
import ExampleReasons from "~/components/molecules/Landing/ExampleReasons.vue";
import ExampleSteps from "~/components/molecules/Landing/ExampleSteps.vue";

import style from "./HowItWorks.module.scss";

// The middle row has its text on the right on desktop.
const rows = [
  {
    chip: "Step 1",
    title: "Tell the genie what happened.",
    text: "The role, how far you got, what they said (or didn't). Five short steps, and you can add your CV for a sharper answer.",
    panel: ExampleSteps,
    textClass: null,
  },
  {
    chip: "Step 2",
    title: "See what most likely went wrong.",
    text: "Honest, likely reasons based on the stage you reached and the role's requirements. No made-up facts about the company.",
    panel: ExampleReasons,
    textClass: "desktop:order-2",
  },
  {
    chip: "Step 3",
    title: "Walk into the next one prepared.",
    text: "Concrete things to do before your next application. Not \"keep practising\".",
    panel: ExampleNextSteps,
    textClass: null,
  },
];
</script>
