import type { APIRoute } from 'astro';

export const GET: APIRoute = ({ site }) => {
  const staging = process.env.SITE_NOINDEX === 'true';
  const body = staging
    ? 'User-agent: *\nDisallow: /\n'
    : `User-agent: *\nAllow: /\n\nSitemap: ${new URL('sitemap-index.xml', site).href}\n`;
  return new Response(body, { headers: { 'Content-Type': 'text/plain' } });
};
