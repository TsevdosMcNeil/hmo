# Sage in the HMO project

How the `codigo` theme works and how to develop it.

[![version](https://img.shields.io/badge/theme-2.0.1-green.svg)](https://semver.org)

The theme was created with Sage 10. Version 2.0.0 upgraded its framework and build tools to the ones Sage 11 uses, but kept its folder structure, Sass and Tailwind 3.

> **Be careful with the official Sage 11 docs.** Anything about Blade, Acorn or Vite applies here. Anything about Tailwind 4, `resources/css` or `resources/js` does not.

| | This project | A standard Sage 11 theme |
|---|---|---|
| Acorn | 6 | 6 |
| Build tool | Vite 8 | Vite 8 |
| CSS | **Tailwind 3 and Sass** | Tailwind 4 |
| Tailwind settings | **`tailwind.config.cjs`** | `@theme` in the CSS |
| Styles folder | **`resources/styles/`** | `resources/css/` |
| Scripts folder | **`resources/scripts/`** | `resources/js/` |
| JavaScript | **Vue 3 and jQuery** | None by default |
| `<html>` and `<head>` | **`index.php`** | `layouts/app.blade.php` |

Related documents:

- [DEPLOY.md](DEPLOY.md): how to publish to staging and live
- [FIRST_VERSION.md](FIRST_VERSION.md): how the old version (Bud and Yarn) worked. Its commands no longer apply

---

## Commands

Everything runs in Docker, from the project root. Composer, Node and WP-CLI don't need to be installed on your computer. The `node`, `composer` and `acorn` commands already run in the right folder.

| Task | Command |
|---|---|
| Start the site with live reload | `docker compose up -d` |
| See the Vite log | `docker compose logs -f node` |
| Install the PHP packages | `docker compose run --rm composer install` |
| Add a PHP package | `docker compose run --rm composer require <package>` |
| Compile for the server | See [Build](#build) |
| Clear Acorn's cache | `docker compose run --rm wpcli acorn optimize:clear --skip-plugins` |
| Clear only the compiled Blade views | `docker compose run --rm wpcli acorn view:clear --skip-plugins` |

Don't use `--skip-themes` with `acorn` commands. The theme provides them, so they would not exist.

---

## Folder structure

```
codigo/
├── acf-json/                 # Post types and taxonomies made in ACF
├── app/
│   ├── Blocks/               # ACF blocks (PHP)
│   ├── Controllers/Ajax.php  # Search, guides and partners requests
│   ├── Fields/               # ACF field groups
│   ├── Options/              # ACF options page
│   ├── PluginCustomisations/ # Changes to Gutenkit, MetaSlider and Yoast
│   ├── Providers/
│   ├── View/                 # View Composers and components
│   ├── setup.php             # Assets, menus, sidebars, AJAX actions
│   └── actions.php, filters.php, functions.php, shortcodes.php
├── config/                   # acf.php and poet.php
├── public/build/             # Compiled files (not in Git, don't edit)
├── resources/
│   ├── fonts/
│   ├── scripts/
│   │   ├── app.js            # Front end
│   │   ├── editor.js         # Block editor
│   │   ├── modules/          # Header, sliders, Waypoints, videos...
│   │   ├── vuecomponents/    # Vue components and calculators
│   │   ├── filters/          # Block filters
│   │   ├── styles/           # Block styles
│   │   └── variations/       # Block variations
│   ├── styles/
│   │   ├── app.scss          # Front end
│   │   ├── editor.scss       # Block editor
│   │   ├── css/
│   │   └── scss/             # assets, blocks, layout, pages, patterns
│   └── views/                # Blade templates
├── widget-for-eventbrite-api/  # Our versions of the Eventbrite plugin's templates
├── index.php                 # <html>, <head> and <body>
├── tailwind.config.cjs
├── theme.json                # Base settings for the block editor
└── vite.config.js
```

A new PHP file in `app/` is only loaded if it's a class, or if it's added to the list in `functions.php`.

---

## Vite

### Development

With `node` running, open the site at its usual address (`WORDPRESS_HOME` in `.env`). Changes to CSS and Vue appear without reloading the page. Changes to Blade files reload it.

While it runs, Vite creates `public/hot`. That file tells the theme to load its CSS and JS from Vite instead of `public/build/`.

**`public/hot` must never be on a server.** The site would have no styles. It's in `.gitignore`.

If changes aren't detected on macOS, uncomment `CHOKIDAR_USEPOLLING: "true"` in the `node` service in `docker-compose.yml`.

### Build

The compiled files aren't in Git, and `deploy.py` builds them for every deployment. Run this only to check the final version locally, or after cloning the project if you don't start `node`.

```bash
docker compose stop node
docker compose run --rm node npm run build
rm -f wordpress/wp-content/themes/codigo/public/hot
```

Check the site with `node` stopped: that's how it will look on the server. Changes to Blade files need a new build too, because Tailwind only includes the classes it finds in them. Then start it again with `docker compose up -d`.

- Sass warnings about `@import` and global functions can be ignored for now.
- **"Didn't resolve at build time" is an error**: the path of a font or image is wrong.

### Environment variables

`vite.config.js` gets its settings from `.env`, through the `node` service in `docker-compose.yml`:

| Variable | From `.env` | Used for |
|---|---|---|
| `APP_URL` | `WORDPRESS_HOME` | Address of the files during development |
| `APP_HOST` | `CADDY_HOSTNAME` | Live reload |
| `APP_PORT` | `WORDPRESS_SSL_PORT` | Live reload |
| `NODE_PORT` | `NODE_PORT` | Vite's port inside Docker |
| `VITE_PATH` | `VITE_PATH` | Public path: `/wp-content/themes/codigo/public/build/` |

### Special settings in `vite.config.js`

| Setting | Why |
|---|---|
| `vue` alias to `vue.esm-bundler.js` | Several components have their HTML in Blade, so Vue has to compile it in the browser. **Without this, the menu and other components disappear** |
| `externalMappings: { jquery }` | `import $ from 'jquery'` uses WordPress's jQuery instead of a second copy |
| `tailwindConfig` | Takes the colours, fonts and sizes for the block editor from `tailwind.config.cjs` |

### Aliases

| Alias | Folder |
|---|---|
| `@scripts` | `resources/scripts` |
| `@styles` | `resources/styles` |
| `@fonts` | `resources/fonts` |
| `@images` | `resources/images` (doesn't exist yet: create it if you need it) |

Don't put `~` before an alias or a package. That was webpack syntax.

To use one of these files in Blade:

```blade
<img src="{{ Vite::asset('resources/images/example.svg') }}" alt="">
```

---

## Styles

### Sass

`app.scss` is the front end and `editor.scss` is the block editor. To add a file, create it in the right folder of `resources/styles/scss/` and import it:

```scss
@import "scss/blocks/my-block";
```

**If the style must also appear in the block editor, import it in both files.**

Inside Sass you can use Tailwind's classes and values:

```scss
.my-block {
  @apply rounded bg-beige;

  @media (min-width: theme("screens.lg")) {
    color: theme("colors.orange");
  }
}
```

### Tailwind 3

The settings are in `tailwind.config.cjs`. Use the [Tailwind 3 documentation](https://v3.tailwindcss.com/docs), not the current one.

What's different from Tailwind's defaults:

- **Colours:** only ours exist. `bg-orange` works, `bg-orange-500` doesn't.
- **Font weights:** only `light`, `normal` and `bold`.
- **Base font size:** 20px, so `1rem` is 20px, not 16px.
- **`text-xs` is bigger than `text-sm`** (0.9rem and 0.8rem), and there's no `text-lg`.
- **`rounded`** is 10px.
- **Screens:** `sm` 640px, `md` 768px, `lg` 1024px, `xl` 1280px, `2xl` 1300px, `3xl` 1700px.
- **Extra variants:** `mobile-only:` (below `sm`), `tablet-only:` (`sm` to `lg`) and `mbtb-only:` (below `lg`).

Don't build class names from pieces, such as `bg-{{ $colour }}`. Tailwind can't find them, so they won't be compiled. Write the full class name somewhere in the code.

### Add a colour

1. Add it to `theme.colors` in `tailwind.config.cjs`.
2. Add it to the ACF colour picker in `resources/scripts/acf-colors.js`.
3. Run the build.

The block editor's palette is created from `tailwind.config.cjs`. Font sizes work the same way, in `theme.fontSize`.

**Don't edit `public/build/assets/theme.json`**: every build replaces it. Other block editor settings go in the `theme.json` in the theme's root.

### Fonts

Aeonik is in `resources/fonts/Aeonik/` and is defined in `scss/assets/fonts.scss`. To add another font, put its files in `resources/fonts/`, define it in that file and add it to `fontFamily` in `tailwind.config.cjs`:

```scss
@font-face {
  font-family: "My Font";
  src: url("@fonts/MyFont/MyFont-Regular.woff2") format("woff2");
  font-weight: normal;
  font-display: swap;
}
```

---

## JavaScript

### Modules

Each feature is a file in `resources/scripts/modules/` that exports a function. To add one, import it in `app.js` and call it in `CDG.onreadyFunctions`.

The modules run first and the Vue components are mounted on the next frame. Keep that order: some modules depend on it.

Libraries in use: Vue 3, Tiny Slider, Isotope, Waypoints, Vimeo Player and tiny-emitter.

```bash
# Add a library, with node running
docker compose exec node npm install <package>
docker compose restart node
```

### Vue

There are two kinds of component in `resources/scripts/vuecomponents/`:

- **`.vue` files** include their own HTML, such as `BlogPosts.vue` and the calculators.
- **`.js` files** only have the logic. Their HTML is in Blade, such as `MenuCollapse.js` and `sections/header.blade.php`.

In Blade, write `@{{ value }}` when Vue should print the value. Without the `@`, Blade tries to print it.

To add a component, import it in `app.js` and mount it only if its element is on the page:

```js
if (document.getElementById('myComponent')) {
  createApp(MyComponent).mount('#myComponent');
}
```

### AJAX requests

The front end gets the address and security code (nonce) from `window.ajaxObject`, which is printed in `app/setup.php`. The code expires, so **clear the page cache after every deployment**. Otherwise search and the filters can fail.

---

## Block editor

### Styles, variations and filters

`editor.js` registers every file in these folders, as long as its name has the right ending:

| Type | Folder | File name |
|---|---|---|
| Styles | `resources/scripts/styles/` | `*.style.js` |
| Variations | `resources/scripts/variations/` | `*.variation.js` |
| Filters | `resources/scripts/filters/` | `*.filter.js` |

A file with another ending is ignored, without an error.

**Style:** adds the class `is-style-<name>` to the block. Its CSS goes in Sass.

```js
export default {
  block: 'core/buttons',
  name: 'samesize-vertical',
  label: 'Same Vertical Size',
  isDefault: false,
};
```

**Variation:**

```js
export default {
  block: 'core/button',
  name: 'button-arrow-down',
  title: 'Arrow Down',
  icon: 'arrow-down-alt',
  description: 'Arrow with link.',
  attributes: { className: 'button-arrow-down' },
  scope: ['block', 'inserter', 'transform'],
  isActive: (attrs) => attrs.className === 'button-arrow-down',
};
```

**Filter:**

```js
export const hook = 'blocks.registerBlockType';
export const name = 'sage/button';

export function callback(settings, blockName) {
  if (blockName !== 'core/button') return settings;

  return {
    ...settings,
    styles: [{ label: 'Large', name: 'large' }],
  };
}
```

---

## ACF Composer

Our ACF blocks, fields and options are PHP classes. ACF PRO must be active. See the [ACF Composer documentation](https://github.com/Log1x/acf-composer).

| Create | Command | Files |
|---|---|---|
| Block | `docker compose run --rm wpcli acorn acf:block Example` | `app/Blocks/Example.php` and `resources/views/blocks/example.blade.php` |
| Field group | `docker compose run --rm wpcli acorn acf:field Example` | `app/Fields/Example.php` |
| Reusable fields | `docker compose run --rm wpcli acorn acf:partial Example` | `app/Fields/Partials/Example.php` |
| Options page | `docker compose run --rm wpcli acorn acf:options Example` | `app/Options/Example.php` |

To show different HTML in the editor, copy the block's view and add `preview-` to its name, such as `preview-example.blade.php`.

If `vendor:publish` says "No publishable resources", run this and try again:

```bash
docker compose run --rm wpcli acorn package:discover --skip-plugins
```

## Post types and taxonomies

They're defined in two places:

| Where | What |
|---|---|
| ACF, saved in `acf-json/` | Projects, Careers, Trainings, Partners and all the custom taxonomies |
| `config/poet.php` | Members |

**Create new ones in ACF**, from the WordPress admin, and commit the new file in `acf-json/`.

After changing `config/poet.php` or `config/acf.php`, clear Acorn's cache.

## Sage Directives

Shortcuts for Blade. See the [full list](https://log1x.github.io/sage-directives-docs/).

```blade
@field('text')          {{-- ACF field --}}
@option('text')         {{-- ACF field from the options page --}}

@query(['post_type' => 'project'])

@posts
  <h2>@title</h2>
  @content
@endposts
```

---

## PHP version

The live server runs PHP 8.3.6. `composer.json` has that version in `config.platform`, so Composer never installs packages the server can't run. When the server is upgraded, change that value, the PHP images in `docker-compose.yml` and `docker/composer/Dockerfile`, and run `composer update`.

## Common problems

| Problem | Solution |
|---|---|
| No styles on the site | Is `node` stopped but `public/hot` still there? Delete it. On a server, it must not exist |
| Blank page | The page starts hidden and JavaScript shows it. Look for the first red error in the browser console |
| `Vite manifest not found` | There's no build. Run it, or start `node` |
| A Tailwind class does nothing | Check that it exists in Tailwind 3 and in our settings, that it isn't built from pieces, and run the build |
| A style works on the site but not in the editor | Import it in `editor.scss` too |
| Menu or other Vue content disappears | Check the `vue` alias in `vite.config.js` |
| `'acorn' is not a registered wp command` | Remove `--skip-themes` and check that `codigo` is the active theme |
| Search shows empty rows | The security code has expired. Reload the page or clear the page cache |

## Moving to Tailwind 4

Not planned. It would mean moving `tailwind.config.cjs` to CSS, replacing Sass, and checking every page, because some classes changed their name or their default value. Treat it as a separate project.
