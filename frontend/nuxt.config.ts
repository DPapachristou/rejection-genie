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
      // Page meta (description, Open Graph, Twitter card) is set in app.vue, from the site URL at runtime.
      title: 'Rejection Genie: Got rejected? Find out why.',
      link: [
        // sizes="32x32" on the .ico lets browsers that support SVG pick favicon.svg instead.
        { rel: 'icon', href: '/favicon.ico', sizes: '32x32' },
        { rel: 'icon', href: '/favicon.svg', type: 'image/svg+xml' },
        { rel: 'apple-touch-icon', href: '/apple-touch-icon.png' },
        { rel: 'manifest', href: '/site.webmanifest' },
      ],
      meta: [{ name: 'theme-color', content: '#f7f6f2' }],
    },
  },
  css: ['~/assets/css/main.css'],
  modules: ['@pinia/nuxt', '@nuxtjs/device', '@nuxt/fonts'],
  // Self-hosted at build time from Google Fonts, with metric-matched fallback faces.
  // Bricolage Grotesque (headings) keeps its optical size axis, so large headings get the display cut.
  fonts: {
    families: [
      {
        name: 'Bricolage Grotesque',
        provider: 'google',
        weights: [500, 700, 800],
        styles: ['normal'],
        variableAxis: { opsz: [[12, 96]] },
      },
      { name: 'DM Sans', provider: 'google', weights: [400, 500, 600], styles: ['normal'] },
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
  // Set at runtime from env, no rebuild needed: NUXT_PUBLIC_API_BASE, NUXT_PUBLIC_SITE_URL (see .env.example).
  runtimeConfig: {
    public: {
      apiBase: 'http://localhost:8000',
      // The site's public URL, for absolute links in meta tags, robots.txt and the sitemap. Empty: left out.
      siteUrl: '',
    }
  }
})