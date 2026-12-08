# WMDE 25 Jahre Wikipedia

WordPress theme for the [25 Jahre Wikipedia](https://wikimedia.de/wikipedia25) site. Blocks are Advanced Custom Fields (ACF) blocks. Styles are Tailwind CSS, compiled from SCSS.

Text domain: `wmde-wikipedia25` (`BB_TEXT_DOMAIN`).

## Requirements

- WordPress with [ACF Pro](https://www.advancedcustomfields.com/pro/)
- The YouTube Light Embed plugin, active on the same site. The W25 Bus block renders that plugin’s player for `https://www.youtube.com/watch?v=MEDIg7EzCVw`. Play stays behind the plugin’s **Akzeptieren & Abspielen** step, which stores consent and then loads a `youtube-nocookie.com` iframe.
- Node.js and npm, for the asset build
- PHP 8

## Setup

From the theme directory:

```sh
npm install
git submodule update --init --recursive
cp .env-example .env
```

`bb-components` is a git submodule. `bb-blocks` is shared block markup committed in this theme.

Edit `.env`:

- `BROWSERSYNC_PROXY_URL`: full URL of the local site, including the scheme, for example `http://wmde.local/wikipedia25`
- `BROWSERSYNC_OPEN_BROWSER`: `true` to open a browser when Gulp starts

## Development

```sh
npm run dev      # compile CSS and JS, watch files, proxy the site with BrowserSync
npm run build    # minified CSS and JS for production
npm run package  # production build, then a theme zip in dist/
```

`npm run dev` watches `src/scss`, `src/js`, `blocks`, `bb-blocks`, and PHP templates. SCSS in `src/scss` is written to `css/`. JavaScript in `src/js/site.js` and `src/js/editor.js` is bundled to `js/`.

`npm run package` runs `mktheme.sh`. That script stamps the version in `style.css` and writes two archives into `dist/`:

- `wmde-25-years-wikipedia.zip`
- `wmde-25-years-wikipedia-<timestamp>.zip`

Install that zip in **Appearance → Themes**. Do not upload `src/`, `node_modules`, or individual PHP files to the live server except as an emergency fix. The zip excludes those development files, and it also removes symlinks in `acf-json`.

While logged in, `Ctrl-E` opens the current post for editing.

## Theme blocks

Custom blocks live in `blocks/`. Each folder with a `block.json` is registered automatically by `blocks/init.php`. Optional `functions.php` in that folder is loaded with the block. Field groups are the `group_*.json` files next to the block, not in `acf-json`.

| Block | Folder |
| --- | --- |
| W25 Hero Video | `blocks/w25-hero-video` |
| W25 Welcome Text | `blocks/w25-welcome-text` |
| W25 Testimonials | `blocks/w25-testimonials` |
| W25 Testimonials Swiper | `blocks/w25-testimonials-swiper` |
| W25 Numbers | `blocks/w25-numbers` |
| W25 Bus | `blocks/w25-bus` |
| W25 News | `blocks/w25-news` |
| W25 Donate CTA | `blocks/w25-donate` |
| W25 Participate CTA | `blocks/w25-participate` |
| W25 GLAM Presents | `blocks/w25-glam` |
| W25 Protect Knowledge | `blocks/w25-protect-knowledge` |
| W25 Cards | `blocks/w25-cards` |
| W25 Event Teaser | `blocks/w25-event-teaser` |
| Swiper for Videos | `blocks/video-swiper` |
| Video Portrait Text | `blocks/video-portrait-text` |

Shared blocks from `bb-blocks` are registered separately through `functions/acf-blocks.php`.

To edit a block’s fields in the WordPress admin, symlink its JSON into `acf-json/` and do not commit that link:

```sh
ln -s ../blocks/w25-cards/group_XXXXXXXX.json acf-json/
```

Save in ACF, then delete the field group in the admin when you are done. That removes the database copy and the symlink. The file in `blocks/` stays.

## Translations

Use `BB_TEXT_DOMAIN` with WordPress i18n functions:

```php
<?php _e('my example text', BB_TEXT_DOMAIN); ?>
```

The constant is the text domain from `style.css`. Edit strings with [Poedit](https://poedit.net). Translation files belong in `languages/`.

## Formatting

Prettier is configured in `package.json` (`printWidth` 200, tabs, single quotes, PHP 8.0). Format on save in the editor.

## Layout

```
blocks/            theme ACF blocks
bb-blocks/         shared ACF blocks
bb-components/     shared components (submodule)
functions/         theme includes, loaded from functions.php
src/scss, src/js   sources compiled to css/ and js/
template-parts/    PHP partials
templates/         page templates
acf-json/          optional symlinks for editing fields in the admin
```
