// The site's public URL (NUXT_PUBLIC_SITE_URL) without a trailing slash, and absolute URLs built from it.
// Open Graph images and canonical links must be absolute. Without a site URL, `absoluteUrl` returns null,
// so the tags that need one are left out.
export const useSiteUrl = () => {
  const siteUrl = (useRuntimeConfig().public.siteUrl || "").replace(/\/+$/, "");

  const absoluteUrl = (path) => (siteUrl ? `${siteUrl}${path}` : null);

  return { siteUrl, absoluteUrl };
};
