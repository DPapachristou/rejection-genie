// The only indexable page is the landing page. Sitemap URLs must be absolute: without
// NUXT_PUBLIC_SITE_URL there is no sitemap (404), and robots.txt doesn't point to one.
export default defineEventHandler((event) => {
  const siteUrl = getSiteUrl(event);

  if (!siteUrl) {
    throw createError({ statusCode: 404 });
  }

  setResponseHeader(event, "Content-Type", "application/xml; charset=utf-8");
  setResponseHeader(event, "Cache-Control", "public, max-age=3600");

  return [
    '<?xml version="1.0" encoding="UTF-8"?>',
    '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
    `  <url><loc>${siteUrl}/</loc></url>`,
    "</urlset>",
    "",
  ].join("\n");
});
