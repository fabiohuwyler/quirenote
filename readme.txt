=== Quirenote ===
Contributors: fabiohuwyler
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A calm, earth-toned block theme for writing with asides and notes in the margin.

== Description ==

Quirenote is a block theme for writing that thinks out loud. It is built the WordPress way, with theme.json, core blocks, section styles and patterns, so everything can be changed in the Site Editor.

Text is set in Figtree, clear and friendly, with dates and small labels in IBM Plex Mono. Colors come from the ground: sand, clay, sage, moss and basalt. The navigation sits in a rounded pill that marks the current page, and on phones it opens full screen over a topographic map pattern.

Posts and pages leave room on the right. Give any paragraph or group the "Aside" style and, on wide screens, it moves into the margin, level with the paragraph before it. On phones and tablets it stays in the text as an indented note.

* Asides in the margin, with no plugin required
* Five color styles: Sand (default), Clay, Sage, Moss and Basalt
* Section styles for groups and columns: Raised, Ink and Accent
* Soft backgrounds: one site-wide "Soft background" used by the patterns, plus seven presets (Topography, Dots, Grid, Waves, Linen, Rings, Stitches)
* Post list patterns: featured post and list, posts with margin notes, table of contents, cards on soft backgrounds, numbered essays
* Work patterns with featured images: work grid, showcase, index, pinboard, featured project, plus project header, project facts and "how it came together"
* A "Project" template for project pages, and a grid archive for portfolio post types
* Image frames for Image and Featured Image blocks: Framed, Polaroid and Taped
* Full-page patterns to start a new page from: Home page (work first), Work, About, Now and Uses
* Patterns: intro, newsletter call to action, essay with asides
* Built-in dark mode with matching dark colors for every style, an Appearance toggle for visitors, and a setting to stay light or dark
* "Page look" per post or page: its own color scheme, accent color, name and logo in the header (with a dark mode logo), shared with child pages if you like
* Header variants (default, centered, minimal) and an editable mobile menu (WordPress 7.0 and later)
* Small extras: sticky notes, field notes for short posts, a timeline list style, before and after, filter pills for categories
* Typography presets: Serif, Serif headings and Mono headings
* Bundled, self-hosted fonts: no requests to outside services

Quirenote pairs well with two plugins by the same author, and works fully without them. Benchnote gives your projects their own pages with a period, status, project log and related projects; Quirenote has templates made for it. Inkaside adds numbered notes to any phrase. It picks up the theme's accent color automatically, and its margin mode has room to breathe beside Quirenote's text.

== Frequently Asked Questions ==

= How does dark mode work? =

Every color style has matching dark colors. By default the site follows the visitor's device, and the Appearance toggle in the header lets visitors choose light, dark or automatic. Under Appearance > Dark mode you can make the site always light or always dark instead; the toggle is then hidden. If the Dark Palette plugin is active, the theme leaves dark mode to the plugin.

= Can a page have its own colors, name or logo in the header? =

Yes. In the editor, open the "Page look" panel in the page settings. Choose a color scheme, an accent color (one of the theme colors or any color), a name for the header, for example the name of a newsletter, and a logo from the Media Library, with an optional second logo for dark mode. Turn on "Use for child pages too" to share these with all pages below.

= How do I change the mobile menu? =

In the Site Editor, open Patterns > Template parts > Mobile menu (WordPress 7.0 and later). It is a normal group of blocks: add text, buttons or social icons, change its colors, or give it a background image, which replaces the topographic lines. If your header was customized before Quirenote 1.2, select its Navigation block and choose "Mobile menu" as the overlay.

= Are there other headers? =

Yes: the page templates "Page with centered header" and "Page with minimal header", and the template parts "Header: centered" and "Header: minimal", which you can use in any template in the Site Editor.

= How do I put something in the margin? =

Select a paragraph or a group in the editor, open the Styles panel in the block settings and choose "Aside". Place it right after the paragraph it belongs to. Asides move into the margin on screens wider than about 1150 pixels.

= How do I use or change the soft backgrounds? =

Select a group, columns or cover block, open the Styles panel and choose "Soft background" or one of the "Soft:" presets.

To change one for the whole site, open Appearance > Editor > Styles > Blocks > Group, pick the style (for example "Soft background") and change its Background. You can upload your own image there, and every block using that style updates. The intro, footer and post card patterns all use "Soft background", so changing it changes them all.

= How do I show my projects? =

Open the inserter, go to Patterns > "Quirenote: Work" and pick a layout. If your site has a portfolio post type (Benchnote's projects, or for example Twentig's Portfolio, also when renamed to "Work"), the patterns show it right away; otherwise they show posts. Every pattern is a Query Loop, so you can switch the post type, category and number of items in the block settings. Give each project a featured image and an excerpt for the best result.

To feature work you are proud of, add one of the "Standout" patterns at the top of the page, then open the Query Loop's settings and filter by the category or tag you use for those projects. The compact ones (Badges, Stamped list, Sticker row, Tickets) take little space. For a work page, the "Wide page" template gives the patterns the full width.

For a single project, choose the "Project" template in the post settings. It shows the title, the excerpt as a summary, the year and category, and the featured image wide, followed by your content.

= How do I start a page from a layout? =

Create a new page and WordPress offers the Quirenote page layouts (Home, Work, About, Now, Uses). You can also find them in the inserter under Patterns > "Quirenote: Pages". For the Home and Work layouts, choose the "Wide page without title" template.

= Where are the post list patterns? =

In the block inserter under Patterns > "Quirenote: Posts". Each one is a Query Loop, so you can change how many posts it shows, from which category, and so on.

= How do I change the colors? =

Open Appearance > Editor > Styles and pick one of the color styles, or change any single color there.

== Changelog ==

= 1.3.0 =
* New in Page look: a logo for the header per post or page, chosen from the Media Library. It replaces the site logo, or sits in front of the name. Show the logo and name or the logo only, and set its width.
* An optional second logo for dark mode, for example a light version of the same graphic.
* "Use for child pages too" now passes the logo on as well.

= 1.2.0 =
* New typography presets in Styles > Typography: Serif, Serif headings and Mono headings. Serif uses the bundled Newsreader font.
* New "Sticky note" style for Group and Paragraph blocks: a small tilted note with a strip of tape. Also as a Sticky notes pattern.
* Field notes: the theme supports the Aside and Status post formats. Two new patterns show them: Field notes (a quiet stream with dates) and Field notes board (sticky notes in a grid). In other post lists, field notes appear without a picture and with a dashed line.
* New "Timeline" style for lists, and a Timeline pattern.
* New Before and after pattern with two sample pictures.
* Templates for projects from the Benchnote plugin: the project page shows period, status, role, tools, links, the project log and related projects. The Work patterns show Benchnote projects first when the plugin is active.
* Highlights from the Inkaside plugin use the theme's colors.
* Built-in dark mode: every color style has dark colors, an Appearance toggle (light, dark, automatic; shown as icons, text or both) sits in the header, and Appearance > Dark mode lets you follow the device, stay light or stay dark.
* New "Page look" panel for posts and pages: a color scheme and accent color per page, and a custom name in the header. Child pages can share them.
* New header variants: centered and minimal, as template parts and page templates.
* New "Filter pills" style for the Terms List block and a Work filter pattern: project categories as pills above the projects, with "All" first and the current category highlighted. The work archive and the category and tag pages of Benchnote projects show it.
* The mobile menu is now a template part, "Mobile menu" (WordPress 7.0 and later). Edit it in the Site Editor: add blocks, change the background, or move the Appearance toggle. Older WordPress versions keep the built-in full-screen menu.

= 1.1.0 =
* New Work patterns with featured images: Featured project, Work grid, Work showcase, Work index and Pinboard. They show your portfolio post type automatically (for example Twentig's Portfolio), or posts.
* New full-page patterns: Home page (work first), Work, About, Now and Uses. WordPress offers them when you create a new page.
* New "Wide page without title" template.
* New Standout patterns for work you are proud of. Large: Spotlight, Bento and Numbered trio. Compact: Badges, Stamped list, Sticker row and Tickets. Choose which projects they show with a category or tag filter in the Query Loop settings.
* New project patterns: Project header, Project facts and "How it came together".
* New "Project" template for project pages, a "Wide page" template for galleries and work pages, and a grid archive for portfolio post types.
* New image styles for Image and Featured Image blocks: Framed, Polaroid and Taped.
* In the table of contents pattern, categories and other details now sit to the right of the dotted line.

= 1.0.0 =
* Initial release.

== Copyright ==

Quirenote WordPress Theme, Copyright 2026 Fabio Huwyler
Quirenote is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Quirenote bundles the following third-party resources:

Figtree
Copyright 2022 The Figtree Project Authors
License: SIL Open Font License, Version 1.1, https://openfontlicense.org
Source: https://github.com/erikdkennedy/figtree

IBM Plex Mono
Copyright 2017 IBM Corp.
License: SIL Open Font License, Version 1.1, https://openfontlicense.org
Source: https://github.com/IBM/plex

Newsreader
Copyright 2020 The Newsreader Project Authors
License: SIL Open Font License, Version 1.1, https://openfontlicense.org
Source: https://github.com/productiontype/Newsreader

Background patterns (assets/patterns/*.svg)
Drawn and generated for Quirenote by the theme author.
License: GPLv2 or later

Before and after pictures (assets/images/before.svg, after.svg)
Drawn for Quirenote by the theme author.
License: GPLv2 or later

Screenshot
The screenshot shows text written for the demo and no images.
License: GPLv2 or later
