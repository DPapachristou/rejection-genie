import { defineStore } from "pinia";
import countries from 'i18n-iso-countries';
import enLocale from 'i18n-iso-countries/langs/en.json';

countries.registerLocale(enLocale);

const allCountries = Object.values(countries.getNames("en", { select: "official" })).sort();

export const useWizardStore = defineStore("wizard", {
  state: () => ({
    cvFile: null,
    currentStep: 'Role Context',
    submissionStatus: null, // null | 'pending' | 'done' | 'error'
    submissionResult: null,
    submissionError: null,
    steps: [
        {
          id: 'Role Context',
          title: "Step 1",
          description: "Give us some context about the role you applied for.",
          icon: '/icons/Step1.svg',
        },
        {
          id: 'Hiring Process',
          title: "Step 2",
          description: "Tell us about the hiring process you went through.",
          icon: '/icons/Step2.svg',
        },
        {
          id: 'Salary & Benefits',
          title: "Step 3",
          description: "Share details about salary and benefits discussed.",
          icon: '/icons/Step3.svg',
        },
        {
          id: 'Job Description',
          title: "Step 4",
          description: "Share the job description you were applying for.",
          icon: '/icons/Step4.svg',
        },
        {
          id: 'Your Impression',
          title: "Step 5",
          description: "Share your overall impression of the company and the interview process.",
          icon: '/icons/Step5.svg',
        }
    ],
    fields: {
      'Role Context':[
      { id: 'role', label: 'Role title', placeholder: 'e.g. Frontend Developer', value: '', type: 'input', required: true },
      { id: 'industry', label: 'Industry', placeholder: 'e.g. Fintech', value: '', type: 'input', required: true },
      { id: 'country', label: 'Country', placeholder: 'Select country', value: '', type: 'dropdown', options: allCountries, required: true },
      { id: 'experience level', label: 'Experience level', placeholder: 'Select experience level', options: ['Entry Level', 'Mid Level', 'Senior Level', 'Executive'], value: '', type: 'select', required: true },
      ],
      'Hiring Process': [
      { id: 'stage', label: 'Stage reached', placeholder: 'Select stage', options: ['Phone Screening', 'HR Interview', 'Technical test or assessment' , 'Interview with hiring manager / team lead', 'Final interview - Senior Management', 'Offer'], value: '', type: 'dropdown', required: true },
      { id: 'feedback', label: 'Feedback received?', placeholder: 'Select feedback', options: ['Positive', 'Negative', 'Neutral', 'None'], value: '', type: 'dropdown', required: true },
      { id: 'notes', label: 'If yes, what feedback did you get?', placeholder: 'What did they say? Quote it if you can', value: '', type: 'textarea'}],
      'Salary & Benefits': [
      { id: 'salary discussed', label: 'Did compensation come up?', placeholder: 'Select yes or no', options: ['Yes', 'No'], value: '', type: 'dropdown', required: true },
      { id: 'currency', label: 'Currency', placeholder: 'e.g. USD, EUR', value: '', type: 'input' },
      { id: 'period', label: 'Period', placeholder: 'Select period', options: ['Monthly', 'Yearly'], value: '', type: 'dropdown'},
      { id: 'salaryType', label: 'Gross / net',  placeholder: 'Select gross or net', options: ['Gross', 'Net'], value: '', type: 'dropdown'},
      {id: 'amount', label: 'Amount you asked for', placeholder: 'e.g. 2000', value: '', type: 'input', validationType: 'number' },
      ],
      'Job Description': [
      { id: 'job description', label: 'Job description', placeholder: 'Paste the job ad here', value: '', type: 'textarea' },
      ],
      'Your Impression': [
      { id: 'overall impression', label: 'Your impressions of the hiring process', placeholder: 'What felt off? Anything they said?', value: '', type: 'textarea' },
      ],
    }
  }),
  actions: {
    setWizardCurrentStep(stepId) {
      this.currentStep = stepId;
      },
    setCvFile(file) {
      this.cvFile = file;
    },
    setSubmissionPending() {
      this.submissionStatus = 'pending'
      this.submissionResult = null
      this.submissionError = null
    },
    setSubmissionDone(result) {
      this.submissionStatus = 'done'
      this.submissionResult = result
    },
    setSubmissionError(error) {
      this.submissionStatus = 'error'
      this.submissionError = error
    },
    setFieldValue(stepId, fieldId, newValue) {
      const field = this.fields[stepId].find(f => f.id === fieldId);
      if (field) {
        field.value = newValue;
      }
    },
  },
  getters: {
      getWizardCurrentStep(state) {
        return state.currentStep;
      },
      getWizardStepData(state) {
        return state.steps.find(step => step.id === state.currentStep);
      },
      getCurrentStepFields(state) {
        return state.fields[state.currentStep] || [];
      },  
    },
});
