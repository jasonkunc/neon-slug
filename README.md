# Neon Slug

**A neo-brutalist WordPress theme with bright colors, bold borders, and text you can actually read.**

![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-black)
![WordPress 6.0+](https://img.shields.io/badge/WordPress-6.0%2B-black)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-black)
![Contrast: WCAG AAA](https://img.shields.io/badge/contrast-WCAG%20AAA-black)

![Neon Slug screenshot one](Screenshot_1.png) 

![Neon Slug screenshot two](Screenshot_2.png) 

Neon Slug takes the neo-brutalist look (flat saturated color, thick black outlines, hard offset shadows, heavy uppercase type) and builds it on a strict accessibility foundation. Every piece of text in the theme's templates is black on a bright color, white on black, or black on white, so contrast is never a trade-off for style.

## Contents

- [Features](#features)
- [Design](#design)
- [Accessibility](#accessibility)
- [Requirements](#requirements)
- [Installation](#installation)
- [Setup](#setup)
- [Customizing](#customizing)
- [What's included](#whats-included)
- [Contributing](#contributing)
- [Changelog](#changelog)
- [License](#license)

## Features

- **Card grid for posts.** Home, archive, category, tag, author and search pages show posts as bordered cards that rotate through five bright colors.
- **Full template set.** Home/blog, single post, page, archive, search, 404 and threaded comments.
- **Two menu locations.** A Primary Menu in the header and a Footer Menu.
- **Footer widget area.** Widgets sit on white cards above a black footer.
- **Custom logo and featured images.** Featured images appear on cards and posts.
- **Block-editor color palette.** The editor offers only the theme's contrast-safe colors (see [Customizing](#customizing)).
- **Mobile friendly.** The layout is responsive, and the menu collapses to a toggle button on small screens.
- **Light on code.** No jQuery, no framework and no external fonts or requests. One stylesheet and one tiny script for the mobile menu.

## Design

| Element | Treatment |
|---|---|
| Borders | 4px solid black on cards, buttons, forms, navigation and quotes |
| Shadows | Hard offset shadows with no blur, which grow on hover |
| Headings | Heavy weight, uppercase, tight line height |
| Body text | System font stack at 18px with a 1.65 line height |
| Header | Yellow band with a thick bottom border and a bordered navigation bar |
| Cards | Pink, cyan, lime, orange and violet, repeating in order |
| Footer | Black, with white text and links |

## Accessibility

Neon Slug is designed to meet WCAG 2.2 at the **AAA level for text contrast** (7:1 or higher). The colors were chosen so every pairing used in the templates clears that bar by a wide margin.

| Pair | Contrast ratio |
|---|---|
| Black on white | 21.00:1 |
| Black on yellow `#FFE600` | 16.57:1 |
| Black on pink `#FF9ED8` | 11.13:1 |
| Black on cyan `#4DEBFF` | 14.64:1 |
| Black on lime `#B4FF39` | 17.30:1 |
| Black on orange `#FFA94D` | 11.03:1 |
| Black on violet `#C4B0FF` | 11.00:1 |
| White on black | 21.00:1 |

**How it was checked.** Beyond calculating these palette pairs, the theme was audited by resolving the final text and background color of every piece of text on rendered pages (home, archives, single post with comments, page, search, 404), in both normal and hover states. The lowest ratio found was 11.00:1.

Other accessibility features:

- **Links are always underlined**, so they never depend on color alone.
- **Visible keyboard focus.** A 4px blue ring (at least 5.5:1 on every card color) appears on every interactive element, and a yellow ring is used on the black footer.
- **Skip link** to jump straight to the main content.
- **Large targets.** Buttons, menu items and form fields are at least 48px tall.
- **Landmarks and labels.** Header navigation, footer navigation and the main content area are labelled, the current menu item is marked with `aria-current`, and the search and comment forms have visible labels.
- **Reduced motion.** Hover and press animations are turned off for people who ask their system to reduce motion.
- **Forced-colors support** for Windows High Contrast mode.
- **Print styles** that drop the colors and shadows.

> **A note on your own content.** The theme controls its own colors, but you control what goes into posts. Text you color manually, images with text in them, or embedded content can still introduce contrast problems. Run a checker such as [axe](https://www.deque.com/axe/) or [WAVE](https://wave.webaim.org/) on your finished site.

## Requirements

- WordPress 6.0 or newer (developed and tested with 6.9.4)
- PHP 7.4 or newer

## Installation

### Option 1: Upload the release zip (recommended)

1. Download `neon-slug.zip` from the [Releases](../../releases) page.
2. In WordPress, go to **Appearance > Themes > Add New > Upload Theme**.
3. Choose the zip, click **Install Now**, then **Activate**.

> Don't use the green **Code > Download ZIP** button on GitHub. It names the folder after the branch (for example `neon-slug-main`), and WordPress expects the theme folder to be called `neon-slug`.

### Option 2: Clone into your themes folder

```bash
cd wp-content/themes
git clone https://github.com/YOUR-USERNAME/neon-slug.git
```

Then activate **Neon Slug** under **Appearance > Themes**.

### Option 3: Local by WP Engine (for testing)

1. Create a new site in [Local](https://localwp.com/).
2. Copy the `neon-slug` folder into the site's `app/public/wp-content/themes/` folder.
3. Activate it from the WordPress admin.

## Setup

1. **Menus.** Go to **Appearance > Menus**, create a menu, and assign it to **Primary Menu** and/or **Footer Menu**.
2. **Footer widgets.** Go to **Appearance > Widgets** and add widgets to **Footer Widgets** (search, recent posts and categories look good).
3. **Logo.** Go to **Appearance > Customize > Site Identity** to upload a logo. It appears above the site title.
4. **Featured images.** Cards crop featured images to a 16:9 ratio, so images around 800×450 or larger work best. Add alt text in the media library.
5. **Front page.** The default home page is the latest-posts card grid. Set a static front page under **Settings > Reading** if you prefer.

## Customizing

### Colors

All colors are CSS variables at the top of `style.css`:

```css
:root{
  --ink:#000000;
  --paper:#FFFFFF;
  --yellow:#FFE600;
  --pink:#FF9ED8;
  --cyan:#4DEBFF;
  --lime:#B4FF39;
  --orange:#FFA94D;
  --violet:#C4B0FF;
  --focus:#0000D6;
}
```

If you change a card color, check that black text on it stays at **7:1 or higher** (use the [WebAIM contrast checker](https://webaim.org/resources/contrastchecker/)). Update the matching entry in `theme.json` as well so the block editor stays in sync.

### Typography

Headings list **Archivo Black** first, then Arial Black and Helvetica Neue, and body text uses the system font stack. No font files are bundled, so visitors see Arial Black unless Archivo Black is installed on their device. To use Archivo Black everywhere, self-host it and add an `@font-face` rule, keeping the fallbacks in `--font-head`.

### Editor colors

`theme.json` limits the block editor to the theme's palette and turns off custom colors and gradients. This protects against accidental low-contrast text. To allow any color, set `"custom": true` under `settings.color` (the contrast guarantee no longer applies to content using custom colors).

## What's included

```
neon-slug/
├── style.css              Theme header, design tokens and all styles
├── functions.php          Theme setup, menus, widgets, scripts
├── theme.json             Block-editor color palette
├── header.php             Header, branding, primary navigation
├── footer.php             Footer widgets, footer menu, credits
├── index.php              Blog / front page card grid
├── single.php             Single post
├── page.php               Static page
├── archive.php            Category, tag, author and date archives
├── search.php             Search results
├── 404.php                Not found page
├── comments.php           Threaded comments
├── searchform.php         Accessible search form
├── template-parts/        Card, single-entry and empty-state markup
├── js/nav.js              Mobile menu toggle
├── LICENSE                GPL-2.0-or-later
└── README.md
```

## Contributing

Issues and pull requests are welcome. Please keep these in mind:

- **Keep contrast at 7:1 or higher** for any new text and background pairing, including hover and focus states.
- **Keep links underlined** and keep keyboard focus clearly visible.
- **Escape output** with the usual WordPress functions (`esc_html`, `esc_url`, `esc_attr`) and keep strings translatable using the `neon-slug` text domain.
- Test with keyboard-only navigation before opening a pull request.

## Changelog

### 1.0.1
- Fixed footer widget links (Recent posts, Categories) rendering white on white.

### 1.0.0
- Initial release.

## License

Neon Slug is licensed under the [GNU General Public License v2 or later](LICENSE), the same license as WordPress.
