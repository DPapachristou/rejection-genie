// NUXT_PUBLIC_SITE_URL without a trailing slash, or "" when it isn't set. Auto-imported in server routes.
export const getSiteUrl = (event) => (useRuntimeConfig(event).public.siteUrl || "").replace(/\/+$/, "");
