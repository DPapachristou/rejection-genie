import { useWizardStore } from "~/stores/wizard";

// Loads GET /api/wizard/config and gives its steps, the initial values and the starting step to the wizard store.
// On the server it waits for the config, so the first page load is rendered with the questions
// (or redirected to /error). On the client it doesn't wait, so navigating to the wizard shows a
// skeleton until the steps arrive. Await it in <script setup>: `await useWizardConfig()`.
export const useWizardConfig = () => {
  const nuxtApp = useNuxtApp();
  const config = useRuntimeConfig();
  const wizardStore = useWizardStore();

  const request = useFetch(`${config.public.apiBase}/api/wizard/config`, {
    key: "wizard-config",
    lazy: true,
    headers: { Accept: "application/json" },
  });

  // "" for every field without a value yet; existing values are kept. The CV is a file, kept apart (cvFile).
  const buildInitialValues = (steps) => ({
    ...Object.fromEntries(
      steps
        .flatMap((step) => step.fields)
        .filter((field) => field.type !== "file")
        .map((field) => [field.name, ""]),
    ),
    ...wizardStore.getValues,
  });

  // Keeps the current step while it's still one of the steps, otherwise the first step,
  // so coming back to the wizard continues where the user left off.
  const resolveStartStepId = (steps) => {
    const currentStepId = wizardStore.getCurrentStepId;
    const hasCurrentStep = steps.some((step) => step.id === currentStepId);

    return hasCurrentStep ? currentStepId : (steps[0]?.id ?? null);
  };

  const setSteps = (data) => {
    if (data?.steps) {
      wizardStore.setSteps(data.steps);
      wizardStore.setValues(buildInitialValues(data.steps));
      wizardStore.setCurrentStepId(resolveStartStepId(data.steps));
    }
  };

  // Client: when the config arrives (or right away, when it's already there after hydration).
  watch(request.data, setSteps, { immediate: true });

  watch(request.error, (error) => {
    if (error) {
      navigateTo("/error");
    }
  });

  // Plain refs, not the request itself: awaiting the request would make the client wait too.
  const result = { data: request.data, error: request.error, status: request.status };

  if (import.meta.server) {
    return request.then(async () => {
      if (result.error.value) {
        await nuxtApp.runWithContext(() => navigateTo("/error"));
      }
      setSteps(result.data.value);
      return result;
    });
  }

  return result;
};
