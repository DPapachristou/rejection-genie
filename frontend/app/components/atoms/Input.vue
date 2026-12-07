<template>
  <select
    v-if="isSelect"
    :id="id"
    :aria-invalid="ariaInvalid"
    :aria-describedby="describedBy"
    @change="$emit('update:modelValue', $event.target.value)"
    :placeholder="placeholder"
    :value="modelValue"
    :class="selectClasses"
  >
    <option
      value=""
      disabled
      hidden
      :selected="isEmpty"
    >
      {{ placeholder }}
    </option>
    <option
      v-for="opt in options"
      :key="opt.value"
      :value="opt.value"
      :class="style.option"
    >
      {{ opt.label }}
    </option>
  </select>

  <textarea
    v-else-if="isTextarea"
    :id="id"
    :aria-invalid="ariaInvalid"
    :aria-describedby="describedBy"
    :placeholder="placeholder"
    :value="modelValue"
    :class="textareaClasses"
    @input="$emit('update:modelValue', $event.target.value)"
  ></textarea>

  <input
    v-else
    :id="id"
    :aria-invalid="ariaInvalid"
    :aria-describedby="describedBy"
    :type="inputType"
    :placeholder="placeholder"
    :value="modelValue"
    :class="inputClasses"
    @input="$emit('update:modelValue', $event.target.value)"
  />
</template>

<script setup>
import style from "./Input.module.scss";

const props = defineProps({
  placeholder: {
    type: String,
    default: "",
  },
  type: {
    type: String,
    default: "text",
  },
  // [{ value, label }]
  options: {
    type: Array,
    default: () => [],
  },
  modelValue: {
    type: [String, Number],
    default: "",
  },
  error: {
    type: String,
    default: "",
  },
  // For the field's <label for>.
  id: {
    type: String,
    default: undefined,
  },
  // Id of the element with the error message, read with the field while it has an error.
  errorId: {
    type: String,
    default: undefined,
  },
});

const isSelect = computed(() => props.type === "select");
const isTextarea = computed(() => props.type === "textarea");
const isEmpty = computed(() => !props.modelValue);
const ariaInvalid = computed(() => (props.error ? "true" : undefined));
const describedBy = computed(() => (props.error ? props.errorId : undefined));

// Numbers are validated by the wizard, so they use a plain text input (no browser spinner).
const inputType = computed(() => (props.type === "number" ? "text" : props.type));

const controlClasses = computed(() => ["block w-full px-3.5", style.control, props.error && style.error]);

const selectClasses = computed(() => [
  controlClasses.value,
  "h-12 pr-9 dense:h-11",
  style.select,
  isEmpty.value && style.empty,
]);
const textareaClasses = computed(() => [controlClasses.value, "py-3 h-46 desktop:h-36 dense:h-24", style.textarea]);
const inputClasses = computed(() => [controlClasses.value, "h-12 dense:h-11"]);
</script>
