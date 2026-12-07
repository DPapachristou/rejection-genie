<template>
  <div class="site-container py-12 mobile:py-8">
    <Card
      variant="raised"
      class="w-full max-w-[560px] mx-auto px-10 py-12 mobile:px-6 mobile:py-10"
      :class="style.card"
      role="status"
      aria-live="polite"
    >
      <Lamp
        class="w-16 h-16 mx-auto"
        :class="style.lamp"
        :smoke-class="style.smoke"
      />
      <h1
        class="mt-6"
        :class="style.title"
      >
        Analyzing your rejection…
      </h1>
      <p
        class="mt-3"
        :class="style.text"
      >
        This can take up to a minute. Please keep this page open.
      </p>
    </Card>
  </div>
</template>

<script setup>
import style from "./Processing.module.scss";
import { watch } from "vue";
import { useWizardStore } from "~/stores/wizard";
import Card from "~/components/atoms/Card/Card.vue";
import Lamp from "~/components/atoms/Lamp.vue";

const router = useRouter();
const wizardStore = useWizardStore();

// If navigated here without a pending submission, redirect home
if (!wizardStore.getSubmissionStatus || wizardStore.getSubmissionStatus === "done") {
  router.replace("/");
}

watch(
  () => wizardStore.getSubmissionStatus,
  (status) => {
    if (status === "done") {
      const resultId = wizardStore.getSubmissionResult.id;

      wizardStore.$reset();

      router.push(`/results/${resultId}`);
    } else if (status === "error") {
      const isRateLimited = wizardStore.getSubmissionError?.status === 429;

      wizardStore.$reset();

      router.push(isRateLimited ? "/error?reason=rate-limit" : "/error");
    }
  },
  { immediate: true },
);
</script>
