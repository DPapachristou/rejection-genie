# Frontend conventions

## Styling: Tailwind for layout, SCSS modules for everything else

Tailwind classes in templates are for **layout only**: display, flex and grid (including direction,
wrap, columns, spans, `self-*`, `shrink-*`), gap, alignment, margin, padding, width and height
constraints, the project's `site-container`, and the responsive variants of these
(`mobile:`, `desktop:`, `fit:`, `flow:`, `dense:`, `short:`).

Everything else goes in a CSS module next to the component (`Button.vue` → `Button.module.scss`):
colors, borders, radius, typography, shadows, backgrounds, transitions, states (hover, focus,
disabled), position, overflow, z-index and any component-specific style.

- Use the design tokens from `app/assets/css/main.css` (`--bg`, `--surface`, `--ink`, `--muted`, `--line`,
  `--accent`, `--stamp`, `--radius`, `--font-size-md`, …) instead of hard-coded colors and sizes. Headings
  (`h1`–`h3`) get the display font from the base styles in `main.css`. For small error text use
  `--stamp-ink`: `--stamp` is too light for text below AA's large size.
- Breakpoints are defined once, as the `@custom-variant` rules in `main.css`. In a module, use the
  `media` mixin with the same names: `@include media(mobile) { … }`. Use `@include hover { … }` for
  hover styles (like Tailwind's `hover:`, only on devices that can hover). Both mixins are available
  in every SCSS file without a `@use`.
- Shared styles (marker square, list item, section title, skeleton shape and pulse, sr-only) are mixins in
  `app/assets/scss/_mixins.scss`: `@use "~/assets/scss/mixins" as *;`.
- Don't use `@apply`, `@reference` or `@variant` in SCSS modules: Tailwind doesn't process `.scss`
  files, so these would reach the browser unprocessed.
- When a class depends on a status, map the status to module classes in the script.
- **Exception:** `ResultsLegacy.vue` keeps `prose` (`@tailwindcss/typography`), because it styles any
  markdown element the old analyses may contain. Only `prose` itself stays in the template: its colors
  are set in `ResultsLegacy.module.scss` through the plugin's `--tw-prose-*` variables.

```vue
<template>
  <button
    class="inline-flex items-center gap-2 px-6 py-3.5"
    :class="[style.button, variantClasses[variant]]"
  >
    <slot />
  </button>
</template>

<script setup>
import style from "./Button.module.scss";

defineProps({ variant: { type: String, default: "primary" } });

const variantClasses = { primary: style.primary, ghost: style.ghost, light: style.light };
</script>
```

```scss
// Button.module.scss
.button {
  border-radius: var(--radius-control);
  font-size: var(--font-size-base);
  font-weight: 600;
}

.primary {
  background-color: var(--accent);
  color: var(--on-accent);
  box-shadow: var(--shadow-button);

  @include hover {
    box-shadow: var(--shadow-button-hover);
  }
}
```

## Stores

- Pinia options stores are plain state containers: getters start with `get` and only return a state
  field; actions start with `set` and only set state.
- No fetching and no Nuxt APIs (`useFetch`, `useRoute`, `navigateTo`, …) in stores. The logic lives in
  the components and composables that use the store.

## Data fetching

- No fetching in pages: put it in a composable (`app/composables/`) and call that.

## Templates

- No logic in templates: no comparisons, ternaries or function calls with logic. Compute the value in
  the script (`computed`, a constant map, or a small handler) and bind that.
