# Neon Slug

A neo-brutalist WordPress theme: flat bright colors, thick black borders and hard offset shadows. Built to meet strict WCAG color-contrast standards.

- Requires WordPress 6.0+ and PHP 7.4+
- Classic theme with a block-editor color palette (`theme.json`)
- License: GPL-2.0-or-later (see `LICENSE`)

## Install

1. Download `neon-slug.zip` from the [Releases](../../releases) page. Do not use the green "Code > Download ZIP" button: it names the folder after the branch, and WordPress needs the folder to be called `neon-slug`.
2. In WordPress go to **Appearance > Themes > Add New > Upload Theme**, choose the zip, then **Install Now** and **Activate**.
3. Assign menus under **Appearance > Menus** (Primary Menu and Footer Menu locations) and add widgets under **Appearance > Widgets** (Footer Widgets).

## Features

- Post grid with rotating card colors (pink, cyan, lime, orange, violet), yellow header, black footer
- Templates for home/blog, posts, pages, archives, search, 404 and comments
- Primary and footer menus, footer widget area, custom logo, featured images
- Block-editor palette limited to contrast-safe colors (custom colors are turned off)

## Accessibility

Every text/background combination meets WCAG 2.2 AAA (7:1 or higher). Black text on all five card colors is 11:1 or better, white on black is 21:1.

| Pair | Ratio |
|---|---|
| Black on white | 21.00:1 |
| Black on yellow `#FFE600` | 16.57:1 |
| Black on pink `#FF9ED8` | 11.13:1 |
| Black on cyan `#4DEBFF` | 14.64:1 |
| Black on lime `#B4FF39` | 17.30:1 |
| Black on orange `#FFA94D` | 11.03:1 |
| Black on violet `#C4B0FF` | 11.00:1 |
| White on black | 21.00:1 |

Also included: a skip link, 4px focus rings (at least 5.5:1 on every card color), 48px minimum touch targets, labeled forms, `aria-current` on the active menu item, and support for `prefers-reduced-motion` and forced-colors modes. Links are always underlined, so they never rely on color alone.

## Development

Edit the theme files directly and test in a local WordPress install (for example, the Local app). The CSS colors are CSS variables at the top of `style.css`. If you change a color, re-check its contrast against black text.

## Changelog

### 1.0.1
- Fix footer widget links (Recent posts, Categories) rendering white on white.

### 1.0.0
- Initial release.
