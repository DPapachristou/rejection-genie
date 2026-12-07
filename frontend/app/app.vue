<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>

<script setup>
// Site-wide defaults for search results and link previews (LinkedIn, Slack, X, …). Every page shares them,
// so a shared results link shows the same card. The title is in nuxt.config.ts.
const DESCRIPTION =
  "Recruiters went quiet. The genie didn't. Tell us how the hiring went and get the most likely reasons you were rejected, plus what to do next time.";
const SHARE_TITLE = "Got rejected? Find out why.";
const SHARE_DESCRIPTION =
  "Recruiters went quiet. The genie didn't. Get the most likely reasons you were rejected, plus what to do next time. Free, no account, about 3 minutes.";
const SHARE_IMAGE_ALT = "Rejection Genie: Got rejected? Find out why.";

const { absoluteUrl } = useSiteUrl();
const shareImage = absoluteUrl("/og-image.png");

useSeoMeta({
  description: DESCRIPTION,
  ogType: "website",
  ogSiteName: "Rejection Genie",
  ogLocale: "en_US",
  ogTitle: SHARE_TITLE,
  ogDescription: SHARE_DESCRIPTION,
  ogImage: shareImage,
  ogImageType: "image/png",
  ogImageWidth: 1200,
  ogImageHeight: 630,
  ogImageAlt: SHARE_IMAGE_ALT,
  twitterCard: "summary_large_image",
  twitterTitle: SHARE_TITLE,
  twitterDescription: SHARE_DESCRIPTION,
  twitterImage: shareImage,
  twitterImageAlt: SHARE_IMAGE_ALT,
});
</script>
