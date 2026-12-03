# MyCustomerGuide

Product review + buying-guide website for **mycustomerguide.com**.
Custom PHP 8 + MySQL, no framework, no build step. Runs on CloudPanel (Nginx + PHP-FPM).

## Features

- **Reviews** with score ring, star rating, verdict, pros/cons, specs table, affiliate buttons (sticky on mobile)
- **Buying guides / articles** and **pages** (About, Contact, Privacy, Disclosure, Terms)
- Categories with icon + colour, search, pagination, related posts
- Reader reviews / comments with star rating + moderation, contact form, newsletter signup (CSV export)
- SEO: clean URLs, canonical, Open Graph, `Product`/`Review`/`Article`/`Breadcrumb` schema, `sitemap.xml`, RSS (`/feed`), auto table of contents
- Admin panel at `/admin/`: posts editor (toolbar, image upload, preview, SEO preview), categories, comments, messages, subscribers, profile
- **E-E-A-T:** author pages (`/author/name/`) with photo, job title, expertise, socials + `ProfilePage`/`Person` schema, "Reviewed by" byline, author box, "How we tested" box
- **Where to buy** table (multiple stores), FAQ accordion, image alt text, auto WebP + resize on upload
- **Settings & SEO** page: GA4, Search Console + Bing verification, social profiles (Organization `sameAs`), IndexNow auto-ping on publish
- Editor: internal-link picker + internal link counter; one-click "Delete demo content"
- **Users & roles:** Admin (everything), Editor (all posts, comments, analytics), Author (own drafts, editor publishes)
- **Site content CMS:** homepage hero, trust stat, "how we review", newsletter, footer text, header + footer menus — all editable
- **Built-in analytics** (cookie-free, cache-safe beacon): visitors, page views, live visitors, channels (Google, social, AI assistants, referral, paid, email), sources, UTM campaigns, top/landing pages, devices, browsers
- **Google connect:** Search Console (queries, clicks, positions) + GA4 (users, channels, countries, cities) inside the admin via a read-only service account
- **Custom code:** `<head>`, after `<body>`, and footer code boxes (GTM, Meta Pixel, AdSense, Clarity…)
- Database upgrades run automatically after `git pull` (`app/migrations.php`)
- Spam protection without cookies on public pages (signed form token + honeypot + rate limit), CSRF on admin, safe image uploads

## Folder layout

```
app/            PHP code (not web-accessible)
  views/        templates (public + admin)
config/         config.sample.php → copy to config.php (git-ignored)
database/       schema.sql + demo content
public/         ← web root (point CloudPanel here)
  admin/        admin panel
  assets/       css, js, images
  uploads/      uploaded images (git-ignored)
```

## First deploy on CloudPanel

1. **Root directory** — CloudPanel → Sites → mycustomerguide.com → *Settings* → Root Directory:
   `mycustomerguide.com/public` → Save.
2. **Database** — *Databases* tab → Add Database (note name, user, password).
3. **Get the code** — SSH in as the site user (CloudPanel → *SSH/FTP* tab shows the user; or `su - mycustomerguide` as root):
   ```bash
   cd ~/htdocs
   mv mycustomerguide.com mycustomerguide.com.bak      # keep the old default files, just in case
   git clone https://github.com/nk94076/mycustomerguide.git mycustomerguide.com
   cd mycustomerguide.com
   cp config/config.sample.php config/config.php
   nano config/config.php                              # add DB name/user/password
   mkdir -p public/uploads && chmod 755 public/uploads
   ```
   Private repo? Create a key with `ssh-keygen -t ed25519`, add `~/.ssh/id_ed25519.pub` as a **Deploy key** in GitHub → repo Settings → Deploy keys, and clone with `git@github.com:nk94076/mycustomerguide.git`.
4. **Install** — open `https://mycustomerguide.com/install.php`, create your admin account, then delete `public/install.php`.
5. **Login** — `https://mycustomerguide.com/admin/`

## Updating

```bash
cd ~/htdocs/mycustomerguide.com && bash deploy.sh
```

**Auto-deploy:** add `SSH_HOST`, `SSH_USER`, `SSH_KEY` secrets in GitHub → Settings → Secrets → Actions. Then every push to `main` deploys automatically (see `.github/workflows/deploy.yml`).

## Varnish cache (CloudPanel)

Public pages set no cookies, so they cache well. If you enable Varnish, add `/admin/` and `/install.php` to the excluded paths, and purge the cache after publishing.

## Local development

```bash
cp config/config.sample.php config/config.php   # set local DB + 'url' => 'http://localhost:8000'
php -S localhost:8000 -t public dev-router.php
```

## Writing tips

- Use `<h2>` headings — they build the table of contents automatically.
- Special boxes: `<div class="tip">…</div>` and `<div class="warning">…</div>`.
- No featured image? A colourful category placeholder is shown.
- Set a future publish date to schedule a post.
