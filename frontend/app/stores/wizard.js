import { defineStore } from "pinia";

// Plain state container: getters return a field, actions set one. The logic lives in the components
// and composables that use the store.
export const useWizardStore = defineStore("wizard", {
  state: () => ({
    steps: [], // From the wizard config, set by useWizardConfig()
    values: {}, // Field values keyed by API name, e.g. { experience_level: "mid_level" }
    currentStepId: null,
    cvFile: null,
    submissionStatus: null, // null | 'pending' | 'done' | 'error'
    submissionResult: null,
    submissionError: null,
  }),
  getters: {
    getSteps: (state) => state.steps,
    getValues: (state) => state.values,
    getCurrentStepId: (state) => state.currentStepId,
    getCvFile: (state) => state.cvFile,
    getSubmissionStatus: (state) => state.submissionStatus,
    getSubmissionResult: (state) => state.submissionResult,
    getSubmissionError: (state) => state.submissionError,
  },
  actions: {
    setSteps(steps) {
      this.steps = steps;
    },
    setValues(values) {
      this.values = values;
    },
    setValue(name, value) {
      this.values[name] = value;
    },
    setCurrentStepId(stepId) {
      this.currentStepId = stepId;
    },
    setCvFile(file) {
      this.cvFile = file;
    },
    setSubmissionPending() {
      this.submissionStatus = "pending";
      this.submissionResult = null;
      this.submissionError = null;
    },
    setSubmissionDone(result) {
      this.submissionStatus = "done";
      this.submissionResult = result;
    },
    setSubmissionError(error) {
      this.submissionStatus = "error";
      this.submissionError = error;
    },
  },
});
