<template>
  <section class="py-24 mobile:py-16">
    <div class="site-container grid grid-cols-[1.05fr_1fr] gap-16 items-center mobile:grid-cols-1 mobile:gap-10">
      <div>
        <span class="eyebrow">Job rejection analysis</span>
        <h1 class="mt-4 text-[clamp(42px,6vw,68px)] font-bold leading-[1.05] tracking-[-0.03em]">
          Rejected?<br />Find out <em class="font-serif font-normal text-gold">why.</em>
        </h1>
        <p class="mt-6 max-w-[480px] text-lg text-muted">
          Tell us about the role and how the hiring process went. Get the most likely reasons you didn't get the
          offer, and what to do differently next time.
        </p>
        <div class="flex flex-wrap gap-3 mt-9">
          <Button to="/wizard">Get your answer &rarr;</Button>
          <Button href="#how" variant="ghost" @click="scrollToHow">How it works</Button>
        </div>
        <p class="mt-5 text-sm text-muted">No account needed. 5 short steps.</p>
      </div>

      <Card as="article" class="p-7 shadow-[0_30px_60px_rgb(0_0_0/0.35)]" aria-label="Example analysis">
        <div class="flex items-center justify-between mb-[18px]">
          <span class="text-lg font-bold">Your analysis</span>
          <span class="eyebrow">Example</span>
        </div>
        <div class="flex flex-wrap gap-2 mb-6">
          <span
            v-for="tag in tags"
            :key="tag"
            class="px-2.5 py-1 border border-border rounded-full text-[13px] text-muted"
          >
            {{ tag }}
          </span>
        </div>

        <div>
          <h3 class="mb-2 text-[15px] font-bold">What likely went wrong</h3>
          <p class="text-sm text-muted">
            You reached the technical round, so your CV did its job. The role asked for strong TypeScript and
            testing experience, and neither shows up clearly in what you shared.
          </p>
        </div>

        <div class="mt-5 pt-5 border-t border-border">
          <h3 class="mb-2 text-[15px] font-bold">What you can do next</h3>
          <ul class="pl-[18px] list-disc marker:text-gold text-sm text-muted">
            <li v-for="item in nextSteps" :key="item">{{ item }}</li>
          </ul>
        </div>
      </Card>
    </div>
  </section>
</template>

<script setup>
import Button from '~/components/atoms/Button.vue';
import Card from '~/components/atoms/Card/Card.vue';

// A plain link to #how, so it still works without JS. With JS, scroll there ourselves: smoothly,
// unless the user prefers reduced motion. The section's scroll-mt-* sets where it stops.
const scrollToHow = (event) => {
  // Leave modified clicks (new tab, new window...) to the browser.
  if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
    return;
  }

  const target = document.getElementById('how');
  if (!target) {
    return;
  }

  event.preventDefault();
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
};

const tags =['Frontend Developer', 'Technical interview', 'No feedback'];

const nextSteps = [
  'Add one project with typed components and unit tests.',
  'Prepare two short stories about debugging in production.',
  'Ask for feedback politely. It often works after a few days.',
];
</script>
