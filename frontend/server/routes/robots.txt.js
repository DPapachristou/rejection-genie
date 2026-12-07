// Crawlers may fetch every page. The flow pages (wizard, processing, results, error) carry
// <meta name="robots" content="noindex">, which a crawler only sees if robots.txt lets it fetch them:
// disallowing them here would keep them unindexed only by luck.
export default defineEventHandler((event) => {
  const siteUrl = getSiteUrl(event);
  const lines = ["User-agent: *", "Allow: /", ...(siteUrl ? ["", `Sitemap: ${siteUrl}/sitemap.xml`] : [])];

  setResponseHeader(event, "Content-Type", "text/plain; charset=utf-8");
  setResponseHeader(event, "Cache-Control", "public, max-age=3600");

  return `${lines.join("\n")}\n`;
});
