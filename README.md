# Quirenote

A calm, earth-toned WordPress block theme for people who tinker, write and want to show what they make.

![Quirenote screenshot](screenshot.png)

Posts leave room in the margin for asides, and your work gets its own layouts: project grids, standout patterns and pages that are ready to fill in. Quirenote is built the WordPress way, with `theme.json`, core blocks, section styles and patterns, so you can change everything in the Site Editor.

**Version** 1.3.0 · **Requires** WordPress 6.6+, PHP 7.4+ · **Tested up to** WordPress 7.1 · **License** GPLv2 or later

## Features

- **Asides in the margin.** Give any paragraph or group the *Aside* style. On wide screens it sits in the margin next to the paragraph before it. On smaller screens it stays in the text as an indented note. No plugin needed.
- **Five color styles.** Sand (default), Clay, Sage, Moss and Basalt.
- **Built-in dark mode.** Every color style has matching dark colors. Visitors can switch between light, dark and automatic, and site owners can choose to always stay light or always stay dark.
- **Page look.** Give a post or page its own color scheme, accent color, header name and logo (with an optional dark mode logo), and optionally pass them on to child pages.
- **Work layouts.** Work grid, showcase, index, pinboard and featured project, plus *Standout* patterns for the projects you're proudest of, a *Project* template and a grid archive for portfolio post types.
- **Post lists.** A featured post with a list, posts with margin notes, a table of contents, cards on soft backgrounds, numbered essays and field notes.
- **Full-page patterns.** Home (work first), Work, About, Now and Uses.
- **Soft backgrounds.** One site-wide *Soft background* plus seven presets: Topography, Dots, Grid, Waves, Linen, Rings and Stitches.
- **Small extras.** Sticky notes, a timeline list style, before and after, filter pills for categories, image frames (Framed, Polaroid, Taped), and header variants (default, centered, minimal) with an editable mobile menu.
- **Typography presets.** Serif, Serif headings and Mono headings.
- **Privacy-friendly.** All fonts are bundled and self-hosted, so the theme makes no requests to outside services.

## Installation

1. Download the latest release, or clone this repository into `wp-content/themes/quirenote`.
2. In WordPress, go to **Appearance → Themes** and activate Quirenote.
3. Open **Appearance → Editor** to choose a color style and start customizing.

## Works well with

Quirenote works fully on its own, and pairs with two plugins by the same author:

- **[Benchnote](https://github.com/fabiohuwyler/benchnote)** gives projects their own pages with a period, status, project log and related projects. Quirenote includes templates made for it.
- **[Inkaside](https://wordpress.org/plugins/inkaside/)** adds numbered notes to any phrase and picks up the theme's accent color automatically.

If the [Dark Palette](https://github.com/fabiohuwyler/Dark-Palette) plugin is active, Quirenote leaves dark mode to the plugin.

## Quick tips

- **Put something in the margin:** select a paragraph or group, open *Styles* in the block settings and choose *Aside*. Place it right after the paragraph it belongs to.
- **Show your projects:** in the inserter, go to *Patterns → Quirenote: Work*. Every pattern is a Query Loop, so you can change the post type, category and number of items.
- **Start a page from a layout:** create a new page and pick one of the Quirenote page layouts. For Home and Work, use the *Wide page without title* template.
- **Edit the mobile menu** (WordPress 7.0+): *Site Editor → Patterns → Template parts → Mobile menu*.

You'll find more answers in [`readme.txt`](readme.txt).

## Project structure

```
quirenote/
├── theme.json        # Colors, typography, spacing, block styles
├── style.css         # Pill navigation, background patterns, margin asides
├── functions.php
├── inc/              # PHP: dark mode (appearance) and page look
├── parts/            # Headers, footer, mobile menu
├── patterns/         # Block patterns
├── templates/        # Block templates (incl. Benchnote templates)
├── styles/           # Color, section and typography variations
└── assets/           # Fonts, background SVGs, images, scripts
```

## Changelog

See the changelog in [`readme.txt`](readme.txt).

## Credits

- [Figtree](https://github.com/erikdkennedy/figtree), [IBM Plex Mono](https://github.com/IBM/plex) and [Newsreader](https://github.com/productiontype/Newsreader), all under the SIL Open Font License 1.1
- Background patterns and images drawn for Quirenote by the author, under GPLv2 or later

## License

Quirenote © 2026 [Fabio Huwyler](https://profiles.wordpress.org/fabiohuwyler/). Released under the [GNU General Public License v2](https://www.gnu.org/licenses/gpl-2.0.html) or later.
