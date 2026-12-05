import { readFileSync } from "node:fs";
import tailwindcss from "@tailwindcss/vite";

// The breakpoints are defined once, as the @custom-variant rules in main.css (used by templates as
// mobile:, desktop:, …). SCSS modules get the same media queries through the `media` mixin in
// app/assets/scss/_media.scss, filled here from those rules.
const mainCss = readFileSync(new URL("./app/assets/css/main.css", import.meta.url), "utf8");
const breakpoints = [...mainCss.matchAll(/@custom-variant\s+([\w-]+)\s+\(@media\s+(.+)\);/g)]
  .map(([, name, query]) => `${name}: "${query}"`)
  .join(", ");

// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  app: {
    head: {
      htmlAttrs: { lang: 'en' },
      title: 'Rejection Genie - Find out why you got rejected',
    },
  },
  css: ['~/assets/css/main.css'],
  modules: ['@pinia/nuxt', '@nuxtjs/device', '@nuxt/fonts'],
  // Self-hosted at build time from Google Fonts, with metric-matched fallback faces.
  fonts: {
    families: [
      { name: 'Inter', provider: 'google', weights: [400, 500, 600, 700], styles: ['normal'] },
      { name: 'Instrument Serif', provider: 'google', weights: [400], styles: ['italic'] },
    ],
  },
  components: { dirs: ['~/components'] },
  vite: {
    plugins: [
      tailwindcss(),
    ],
    css: {
      preprocessorOptions: {
        scss: {
          additionalData: `@use "~/assets/scss/media" as * with ($queries: (${breakpoints}));\n`,
        },
      },
    },
  },
  runtimeConfig: {
    public: {
      apiBase: 'http://localhost:8000'
    }
  }
})