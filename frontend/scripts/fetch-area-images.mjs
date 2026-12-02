// Fetches the town photos used on the Areas page from Wikimedia Commons,
// crops them to 720x480 WebP and keeps a copy in storage/ so later builds reuse them.
// Never fails the build: a photo that cannot be fetched falls back to the plain tile.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(here, '..', '..');
const list = JSON.parse(fs.readFileSync(path.join(here, '..', 'src', 'data', 'area-images.json'), 'utf8'));
const cache = process.env.AREA_IMAGE_CACHE || path.join(root, 'storage', 'app', 'area-images');
const out = path.join(here, '..', 'public', 'images', 'areas');
const UA = 'SiteBuildImageFetch/1.0 (static site build; fetches each listed file once)';
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

try {
  fs.mkdirSync(cache, { recursive: true });
  fs.mkdirSync(out, { recursive: true });
  let sharp = null;
  try { sharp = (await import('sharp')).default; } catch { console.log('area images: sharp not available, keeping JPEGs'); }
  const ext = sharp ? 'webp' : 'jpg';

  let misses = 0;
  for (const item of list) {
    if (misses >= 2) { console.log('area images: source unreachable, leaving the rest for the next build'); break; }
    const cached = path.join(cache, `${item.slug}-720.${ext}`);
    if (!fs.existsSync(cached) || fs.statSync(cached).size < 2000) {
      const url = 'https://commons.wikimedia.org/wiki/Special:FilePath/' + encodeURIComponent(item.file) + '?width=960';
      let done = false;
      for (let attempt = 0; attempt < 3 && !done; attempt++) {
        try {
          const res = await fetch(url, { headers: { 'User-Agent': UA }, signal: AbortSignal.timeout(30000) });
          const type = res.headers.get('content-type') || '';
          if (!res.ok || !type.startsWith('image/')) throw new Error(`HTTP ${res.status} ${type}`);
          let buf = Buffer.from(await res.arrayBuffer());
          if (sharp) buf = await sharp(buf).rotate().resize(720, 480, { fit: 'cover' }).webp({ quality: 70 }).toBuffer();
          fs.writeFileSync(cached, buf);
          done = true;
          misses = 0;
          console.log(`area images: fetched ${item.slug}`);
        } catch (e) {
          console.log(`area images: ${item.slug} attempt ${attempt + 1} failed (${e.message})`);
          await sleep(2000 * (attempt + 1));
        }
      }
      if (!done) misses++;
      await sleep(600);
    }
    if (fs.existsSync(cached)) fs.copyFileSync(cached, path.join(out, `${item.slug}.${ext}`));
  }
} catch (e) {
  console.log('area images: skipped (' + e.message + ')');
}
