<template>
  <div class="flex flex-wrap gap-3 mobile:flex-col">
    <Button
      class="mobile:w-full"
      @click="startNewAnalysis"
    >
      Start a new analysis
    </Button>
    <Button
      v-if="showCopyLink"
      variant="ghost"
      class="mobile:w-full"
      @click="copyLink"
    >
      {{ copyLabel }}
    </Button>
    <span
      :class="style.status"
      role="status"
      aria-live="polite"
    >
      {{ statusMessage }}
    </span>
  </div>
</template>

<script setup>
import Button from "~/components/atoms/Button.vue";
import { useWizardStore } from "~/stores/wizard";

import style from "./ResultsActions.module.scss";

defineProps({
  showCopyLink: {
    type: Boolean,
    default: true,
  },
});

const router = useRouter();
const wizardStore = useWizardStore();

// Same reset the processing page does after a submission, so the wizard starts empty.
const startNewAnalysis = () => {
  wizardStore.$reset();
  router.push("/wizard");
};

const copyState = ref("idle"); // 'idle' | 'copied' | 'failed'
const copyLabel = computed(() => ({ idle: "Copy link", copied: "Copied", failed: "Couldn't copy" })[copyState.value]);
// Read by screen readers only after a copy attempt.
const statusMessage = computed(() => (copyState.value === "idle" ? "" : copyLabel.value));

let resetTimer = null;

const copyLink = async () => {
  try {
    await navigator.clipboard.writeText(window.location.href);
    copyState.value = "copied";
  } catch {
    copyState.value = "failed";
  }

  clearTimeout(resetTimer);
  resetTimer = setTimeout(() => {
    copyState.value = "idle";
  }, 2000);
};

onBeforeUnmount(() => clearTimeout(resetTimer));
</script>
