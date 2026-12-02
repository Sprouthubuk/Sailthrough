import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

// SITE_URL is set on the server (see README). It drives canonical links and the sitemap.
export default defineConfig({
  site: process.env.SITE_URL || 'https://www.sailthroughdriving.com',
  trailingSlash: 'always',
  build: { format: 'directory' },
  // Fetch a page as soon as its link is hovered or touched, so clicks feel instant.
  prefetch: { prefetchAll: true, defaultStrategy: 'hover' },
  integrations: [sitemap({ filter: (page) => !page.includes('/thank-you/'), lastmod: new Date(), changefreq: 'monthly' })],
});
