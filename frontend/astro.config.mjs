import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

// SITE_URL is set on the server (see README). It drives canonical links and the sitemap.
export default defineConfig({
  site: process.env.SITE_URL || 'https://www.sailthroughdriving.com',
  trailingSlash: 'always',
  build: { format: 'directory' },
  integrations: [sitemap({ filter: (page) => !page.includes('/thank-you/') })],
});
