<template>
  <select
    v-if="isSelect"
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
    :placeholder="placeholder"
    :value="modelValue"
    :class="textareaClasses"
    @input="$emit('update:modelValue', $event.target.value)"
  ></textarea>

  <input
    v-else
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
});

const isSelect = computed(() => props.type === "select");
const isTextarea = computed(() => props.type === "textarea");
const isEmpty = computed(() => !props.modelValue);

// Numbers are validated by the wizard, so they use a plain text input (no browser spinner).
const inputType = computed(() => (props.type === "number" ? "text" : props.type));

const controlClasses = computed(() => ["block w-full px-3.5 py-2.5", style.control, props.error && style.error]);

const selectClasses = computed(() => [
  controlClasses.value,
  "h-11 dense:h-10",
  style.select,
  isEmpty.value && style.empty,
]);
const textareaClasses = computed(() => [controlClasses.value, "h-46 desktop:h-36 dense:h-24", style.textarea]);
const inputClasses = computed(() => [controlClasses.value, "h-11 dense:h-10"]);
</script>
