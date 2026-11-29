import type { RouterConfig } from "@nuxt/schema";
import { START_LOCATION } from "vue-router";

// Mirrors Nuxt's default scrollBehavior, with explicit behaviours:
// - in-page hash links (e.g. NuxtLink to "#how") scroll smoothly, unless the user prefers reduced motion;
// - everything else (new page, back/forward) jumps instantly. This matters because main.css sets
//   `scroll-behavior: smooth` on <html> for plain anchors, which would otherwise also animate page changes.

const prefersReducedMotion = () => import.meta.client && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

// Honour the target's scroll-margin-top (and any scroll-padding-top on <html>).
const hashOffset = (selector: string) => {
  try {
    const el = document.querySelector(selector);
    if (el) {
      return (
        (Number.parseFloat(getComputedStyle(el).scrollMarginTop) || 0) +
        (Number.parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0)
      );
    }
  } catch {
    // Invalid selector: fall through.
  }
  return 0;
};

export default <RouterConfig>{
  scrollBehavior(to, from, savedPosition) {
    const samePage = from !== START_LOCATION && to.path.replace(/\/$/, "") === from.path.replace(/\/$/, "");

    if (samePage) {
      if (to.hash) {
        return { el: to.hash, top: hashOffset(to.hash), behavior: prefersReducedMotion() ? "instant" : "smooth" };
      }
      if (from.hash) {
        return { left: 0, top: 0, behavior: "instant" };
      }
      return false;
    }

    const position = () => {
      if (savedPosition) {
        return { ...savedPosition, behavior: "instant" as const };
      }
      if (to.hash) {
        return { el: to.hash, top: hashOffset(to.hash), behavior: "instant" as const };
      }
      return { left: 0, top: 0, behavior: "instant" as const };
    };

    // Initial load: nothing to wait for.
    if (from === START_LOCATION) {
      return position();
    }

    // Wait until the new page has rendered, as Nuxt's default does.
    return new Promise((resolve) => {
      useNuxtApp().hooks.hookOnce("page:loading:end", () => {
        requestAnimationFrame(() => resolve(position()));
      });
    });
  },
};
