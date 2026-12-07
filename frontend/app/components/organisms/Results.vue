<template>
  <!-- Reading column: narrower than the 1160px page container. -->
  <div class="site-container pt-14 pb-20 mobile:pt-8 mobile:pb-14">
    <div class="w-full max-w-[780px] mx-auto">
      <ResultsSkeleton v-if="isLoading" />

      <article
        v-else
        class="grid gap-12 mobile:gap-9"
      >
        <ResultsHeader :context="result.context" />

        <template v-if="isReady">
          <ResultsReasons :reasons="result.analysis.likely_reasons" />
          <ResultsNextSteps :steps="result.analysis.next_steps" />
          <ResultsPepTalk :text="result.analysis.pep_talk" />
          <ResultsActions />
        </template>

        <template v-else-if="isLegacy">
          <ResultsLegacy :markdown="result.analysis" />
          <ResultsActions />
        </template>

        <Card
          v-else
          class="px-8 py-10 mobile:px-5 mobile:py-8"
          :class="style.message"
        >
          <p :class="style.messageText">{{ result.analysis }}</p>
          <ResultsActions
            :show-copy-link="false"
            class="justify-center mt-8"
          />
        </Card>
      </article>
    </div>
  </div>
</template>

<script setup>
import Card from "~/components/atoms/Card/Card.vue";
import ResultsHeader from "~/components/molecules/Results/ResultsHeader.vue";
import ResultsReasons from "~/components/molecules/Results/ResultsReasons.vue";
import ResultsNextSteps from "~/components/molecules/Results/ResultsNextSteps.vue";
import ResultsPepTalk from "~/components/molecules/Results/ResultsPepTalk.vue";
import ResultsActions from "~/components/molecules/Results/ResultsActions.vue";
import ResultsLegacy from "~/components/molecules/Results/ResultsLegacy.vue";
import ResultsSkeleton from "~/components/molecules/Results/ResultsSkeleton.vue";

import style from "./Results.module.scss";

const KNOWN_STATUSES = ["ready", "legacy", "message"];

const config = useRuntimeConfig();
const route = useRoute();
const router = useRouter();

// { id, status: 'ready' | 'legacy' | 'message', analysis, context }
const result = ref(null);

const isLoading = computed(() => !result.value);
const isReady = computed(() => result.value?.status === "ready");
const isLegacy = computed(() => result.value?.status === "legacy");

onMounted(async () => {
  try {
    const response = await $fetch(`${config.public.apiBase}/api/wizard/submission/${route.params.id}`, {
      headers: { Accept: "application/json" },
    });

    if (!KNOWN_STATUSES.includes(response?.status)) {
      throw new Error(`Unexpected analysis status: ${response?.status}`);
    }

    result.value = response;
  } catch (error) {
    router.push(error?.status === 429 ? "/error?reason=rate-limit" : "/error");
  }
});
</script>
