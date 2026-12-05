<template>
  <select
    v-if="type === 'select'"
    @change="$emit('update:modelValue', $event.target.value)"
    :placeholder="placeholder"
    :value="modelValue"
    :class="[baseClasses, 'h-11 dense:h-10 cursor-pointer', textStyle, stateClasses]"
  >
    <option
      value=""
      disabled
      hidden
      :selected="!modelValue"
    >
      {{ placeholder }}
    </option>
    <option
      v-for="opt in options"
      :key="opt.value"
      :value="opt.value"
      class="bg-surface-2 text-text"
    >
      {{ opt.label }}
    </option>
  </select>

  <textarea
    v-else-if="type === 'textarea'"
    :placeholder="placeholder"
    :value="modelValue"
    :class="[baseClasses, 'h-46 desktop:h-36 dense:h-24 resize-y text-text', stateClasses]"
    @input="$emit('update:modelValue', $event.target.value)"
  ></textarea>

  <input
    v-else
    :type="inputType"
    :placeholder="placeholder"
    :value="modelValue"
    :class="[baseClasses, 'h-11 dense:h-10 text-text', stateClasses]"
    @input="$emit('update:modelValue', $event.target.value)"
  />
</template>

<script setup>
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

const baseClasses = [
  "block w-full px-3.5 py-2.5 text-[15px] leading-normal",
  "bg-surface-2 placeholder:text-muted",
  "border rounded-control outline-none transition-[border-color,box-shadow] duration-150",
  "focus:ring-[3px]",
];

// Numbers are validated by the wizard, so they use a plain text input (no browser spinner).
const inputType = computed(() => (props.type === "number" ? "text" : props.type));

const textStyle = computed(() => (props.modelValue ? "text-text" : "text-muted"));

const stateClasses = computed(() =>
  props.error
    ? "border-danger focus:border-danger focus:ring-danger/25"
    : "border-border focus:border-gold focus:ring-gold/20",
);
</script>
