# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

Custom WordPress theme for JohnAbeln.com (author site: books, poems, stories, blog). This directory is the theme only; the WordPress install is three levels up (`../../../wp-config.php`). There are no tests and no linter. The git remote is `origin` on GitHub (public repo).

## Build

Vite builds one entry, `scripts/app.js` (which imports `src/app.less`), to the two files WordPress enqueues in `includes/try-enqueue.php`: `dist/scripts/app.js` and `dist/styles/app.css`. Locally, source edits do nothing until `dist/` is rebuilt; on deploy, CI rebuilds it (see Deploy).

- `npm run build`: one-off production build.
- `npm run dev`: `vite build --watch`, rebuilds `dist/` on change. There is no Vite dev server/HMR integration with WordPress; refresh the browser.

Constraints baked into `vite.config.js` (keep them):

- Output filenames are fixed (no hashes) because the PHP enqueues fixed paths; cache busting is the `filemtime` version in `try-enqueue.php`.
- `format: 'iife'` + `cssCodeSplit: false`: WordPress loads the bundle as a classic script, and iife would otherwise inline the CSS into the JS.
- `emptyOutDir: false`: files in this tree carry a macOS `deny delete` ACL, so Vite cannot empty `dist/`; it overwrites in place. The same ACL blocks `rm` on existing files.
- LESS `math: 'always'`: Bootstrap 3 LESS needs pre-Less-4 division.

JS is ES modules with jQuery 1.x from npm. `scripts/jquery-global.js` sets `window.$`/`window.jQuery` and must be imported before `scripts/vendor/bootstrap.bundle.min.js` (Bootstrap 4 beta JS, expects a global `$`); import jQuery through that file, not from `'jquery'` directly.

Image URLs in LESS use the absolute `@img-path` (`/wp-content/themes/johns-theme/images/`); Vite prints a harmless "didn't resolve at build time" warning for each.

There is no local WordPress: `wp-config.php` points at the remote hosted database, and the local `php` CLI is broken (missing icu4c), so PHP changes cannot be linted or run here.

## Deploy

Every push to `main` deploys to GoDaddy Managed WordPress via `.github/workflows/deploy.yml` (also runnable by hand from the Actions tab). It uses GoDaddy's `gd-wordpress-deployer` action: rsync over SSH, changed files only. **Pushing to `main` changes the live site.**

- CI runs `npm ci && npm run build` and deploys that output, so the live JS/CSS always match the source on `main`. The committed `dist/` is only what a local WordPress serves; rebuild and commit it when convenient, but a stale copy cannot reach the site. A build failure stops the deploy.
- Only runtime files ship (`*.php`, `style.css`, `screenshot.png`, `dist`, `images`, `includes`, `partials`, `taxonomies`, `types`); a new top-level runtime folder must be added to the `cp` list in the workflow.
- Files are staged under `deploy/johns-theme/` and deployed into `wp-content/themes`, because the action's ignore list skips a top-level `index.php`. For the same reason `cleanup_deleted_files` must stay `'no'` (it would delete other themes), so a file deleted from the repo stays on the server until removed by hand. Leftover `includes/*.php`, `types/*.php` or `taxonomies/*.php` files there are still auto-included by `functions.php`.
- The deploy key is the `PRIVATE_KEY` repository secret; the SSH host is the `*.ssh.myftpupload.com` name, not the public domain.

## Architecture

**Theme wrapper (Roots-style).** `includes/try-wrapper.php` hooks `template_include` so every request renders `wrapper.php`, which outputs `partials/head`, `partials/header`, then calls `try_get_template()` to include the template WordPress actually selected (`page.php`, `single-book.php`, ...), then `partials/footer`. Consequently page templates contain only the `<main>` body: never call `get_header()`/`get_footer()` in them.

**Auto-includes.** `functions.php` globs `taxonomies/*.php`, `types/*.php`, and `includes/*.php` and includes every file whose name does **not** start with `_`. Prefix a file with `_` to disable it without deleting it. New post types/taxonomies/hooks need only a new file in the right folder.

**Content model.** Custom post types `book`, `poem`, `story` (`types/`); taxonomies `genre` and `series` on `book` (`taxonomies/`). Listing pages are page templates matched by slug (`page-books.php`, `page-poems.php`, `page-stories.php`, `page-blog.php`) that run their own `query_posts`.

**ACF Pro flexible content drives page bodies.** ACF Pro is a required plugin; field groups are defined in the WP admin/database, not in code. Templates loop a flexible-content field and render each row with `try_get_template_part('partials', get_row_layout(), true, $params)`, which resolves to `partials/{layout_name}.php`; so an ACF layout name must match a partial filename, and the partial reads `$params['section_class']` / `$params['ctr']` plus `get_sub_field()`.

- Two different field names are in use: `content_sections` (`front-page.php`, `page.php`, `page-poems.php`) and `page_sections` (`page-books.php`, `page-stories.php`, `single-book.php`).
- `front-page.php` is the exception: it renders its layouts inline in a long `if/elseif` on `get_row_layout()` instead of using partials.
- Book fields used across templates: `front_cover_thumb`, `sub_title`, `book_page_content`, `home_page_snippet`, `amazon_link_url`.

**Scroll animations.** Markup opts in with `nvs-animation-type="fadeInUp"` and `nvs-animation-delay` attributes; `scripts/animate.js` adds the matching animate.css classes when the element scrolls into view.

**Styles.** LESS with Bootstrap 3 partials imported selectively in `src/app.less` (the only style entry) (grid, type, navbar, utilities: not forms or components). Theme styles live in `src/styles/` (`variables.less`, `mixins.less`, `global.less`, `modules/*.less`).

**Conventions.** Theme functions are prefixed `try_`. `page.php` hardcodes page ID `7` as the poetry parent for prev/next navigation.
