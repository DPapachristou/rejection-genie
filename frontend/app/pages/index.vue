<template>
  <div class="w-full">
    <Hero />
    <HowItWorks />
    <Faq />
    <FinalCta />
  </div>
</template>

<script setup>
import Hero from "~/components/organisms/Hero.vue";
import HowItWorks from "~/components/organisms/HowItWorks.vue";
import Faq from "~/components/organisms/Faq.vue";
import FinalCta from "~/components/organisms/FinalCta.vue";

// The landing page is the only indexed page: its URL is the canonical one, also for link previews.
const { absoluteUrl } = useSiteUrl();
const canonicalUrl = absoluteUrl("/");

useSeoMeta({ ogUrl: canonicalUrl });
useHead({ link: canonicalUrl ? [{ rel: "canonical", href: canonicalUrl }] : [] });
</script>
