import { useWizardStore } from "~/stores/wizard";

export const useWizard = () => {
  const config = useRuntimeConfig();
  const wizardStore = useWizardStore();

  // What POST /api/wizard/submit receives: the values (keys are the API's) plus the CV, if any.
  const buildSubmitPayload = () => {
    const cvFile = wizardStore.getCvFile;

    return {
      ...Object.fromEntries(Object.entries(wizardStore.getValues).filter(([, value]) => value != null)),
      ...(cvFile ? { cv: cvFile } : {}),
    };
  };

  const submitWizard = () => {
    const formData = new FormData();

    for (const [name, value] of Object.entries(buildSubmitPayload())) {
      formData.append(name, value);
    }

    return $fetch(`${config.public.apiBase}/api/wizard/submit`, {
      method: "POST",
      body: formData,
      headers: { Accept: "application/json" },
    });
  };

  const startSubmission = () => {
    wizardStore.setSubmissionPending();

    submitWizard()
      .then((result) => wizardStore.setSubmissionDone(result))
      .catch((error) => wizardStore.setSubmissionError(error));
  };

  return { submitWizard, startSubmission };
};
