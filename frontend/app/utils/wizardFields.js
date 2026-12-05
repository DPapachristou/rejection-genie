// Shared by every wizard step. Fields are the ones from GET /api/wizard/config.

const isEmpty = (value) => !value;

const isRequiredIfMet = (rule, values) => rule && values[rule.field] === rule.value;

// The error message for a field, or "" when it's valid.
export const validateField = (field, values) => {
  const value = values[field.name];

  if (isEmpty(value)) {
    if (field.required) {
      return "This field is required";
    }
    if (isRequiredIfMet(field.required_if, values)) {
      return field.required_if.message;
    }
    return "";
  }

  if (field.type === "number" && isNaN(value)) {
    return "Please enter a valid number";
  }

  return "";
};

// As in the original step components: a field's error goes away as soon as the field has a value,
// except on Salary & Benefits, where errors stay until the next Continue.
const STEPS_KEEPING_ERRORS_UNTIL_CONTINUE = ["salary_benefits"];

export const clearsErrorsOnInput = (step) => !STEPS_KEEPING_ERRORS_UNTIL_CONTINUE.includes(step.id);

// Side effects of changing a field, keyed by field name.
// The selected country suggests its currency (the backend sends it with each country option).
const FIELD_EFFECTS = {
  country: (option, setValue) => {
    if (option?.currency) {
      setValue("currency", option.currency);
    }
  },
};

export const applyFieldEffects = (field, value, setValue) => {
  const effect = FIELD_EFFECTS[field.name];

  if (effect) {
    effect(
      field.options?.find((option) => option.value === value),
      setValue,
    );
  }
};
