# Column

An editorial theme for **GetSimple CMS CE**: a magazine, a news site or a personal journal, built from ordinary pages, with light and dark reading modes.

No framework, no CDN, no build step. Hand written CSS, system fonts, optional SimplePress settings.

## How stories work

GetSimple has no posts, so Column treats pages as articles:

- **A category is a normal page.** Its slug is listed in `categories` in `config.inc.php`, for example `design`.
- **An article is a child page of that category.** Create a page, set its parent to the category page, choose the `template.php` page template, publish.
- **The home page lists the newest child pages** across all categories, sorted by publication date.
- **A category page** with the `category.php` template lists its own children.
- **A story photo** is `images/<page-slug>.jpg` in the theme folder, for example `images/my-story.jpg` for the page `my-story`. Without it the theme uses the next photo from the `post_images` pool, so lists never break.
- **Demo content**: until the first real article exists, the `demo_posts` list in `config.inc.php` fills the page. It is ignored as soon as child pages appear.

No plugin is required. SimplePress only adds settings.

## Highlights

- **Three home page layouts**: `home-magazine.php`, `home-news.php`, `home-journal.php`, plus `home.php` with the default section list.
- **Section types**: hero with a featured story, latest stories, categories with counters, editors picks, a large quote, the newsletter block and a closing call to action.
- **Four navigation styles**: classic bar, centred masthead, split around the wordmark and a floating pill.
- **Article reading layout**: serif type, a drop cap, pull quotes, breadcrumbs, author date, related stories and a sticky sidebar with topics and the latest pieces.
- **Five page templates**: article with a right sidebar, article with a left sidebar, narrow reading column, full width and a contact page with a map. The `category.php` template turns any page into an archive.
- **Light and dark mode**, remembered in the browser, no flash while loading.
- **SimplePress ready**: 22 settings and a live customizer. Works the same without the plugin.
- **Accessible**: skip link, visible focus, keyboard menus, real headings, reduced motion support.

## Installation

1. Unpack the ZIP so the folder sits in `theme/Column/`.
2. In the admin go to **Theme** and activate **Column**.
3. Edit `config.inc.php`: publication name, contact details, colours and demo sections.
4. Give the `index` page one of the `home-*.php` templates.
5. Create the category pages listed in `categories`, then add child pages as articles.

## Configuration

| Key | What it does |
| --- | --- |
| `theme.mode` | Starting colour mode: `light` or `dark`. |
| `nav_style` | `classic`, `centered`, `split` or `pill`. |
| `container` | `default`, `wide` or `narrow`. |
| `palette.light`, `palette.dark` | Background, surface, ink, muted, accent and line colours. |
| `brand` | Publication name, tagline and the letter in the square mark. |
| `nav_cta` | Header button; `#letter` jumps to the newsletter block. |
| `contact` | Email, phone, address, hours and an optional map embed URL. |
| `social` | Footer links: label and URL. |
| `categories` | Category slug, name and one-line description. |
| `post_images` | Photo pool for articles that have no own image. |
| `sections` / `homes` | Section lists: the default home page and the three layouts. |
| `demo_posts` | Sample stories shown before the first real article exists. |
| `strings` | Interface labels, handy for a site that is not in English. |

## SimplePress

Settings appear under **Appearance → Theme**, with a live customizer on the site: colour mode, navigation style, content width, accent colours, publication name, tagline, header button, hero heading and image, a switch for every section, footer note and contact details.

Saved values override the file. Images accept a media library file, an absolute URL or a theme path such as `images/story-1.jpg`.

### Compatibility

| Environment | Result |
| --- | --- |
| GetSimple CMS CE 3.3, PHP 7.4 to 8.5 | tested on PHP 8.5 |
| SimplePress 6.8 | 22 fields and the customizer |
| Older SimplePress without the customizer API | detected and skipped |
| No SimplePress | works from `config.inc.php` |

## Structure

```
Column/
├── config.inc.php      settings, categories, demo stories
├── functions.php       helpers, story queries, SimplePress integration
├── header.inc.php      head, masthead, navigation and drawer
├── footer.inc.php      footer
├── home.php            default sections
├── home-magazine.php   magazine layout
├── home-news.php       news layout
├── home-journal.php    quiet issue layout
├── template.php        article with a right sidebar
├── page-sidebar-left.php
├── page-centered.php
├── page-fullwidth.php
├── category.php        archive for one category
├── contact.php
├── parts/              one file per section and shared blocks
├── css/style.css
├── js/theme.js
├── images/             Pexels placeholders, screenshot and thumbnail
└── README.md
```

## Photos

Demo photos are from [Pexels](https://www.pexels.com/) and free to use under the [Pexels license](https://www.pexels.com/license/). Replace the files in `images/` with your own or point the config at new ones.

Names, dates and stories in the demo are fictional.

## Preview images

`images/screenshot.png` is a 1280×840 capture of the demo home page.
`images/thumb.png` is the 704×576 catalogue thumbnail (11:9): the whole
screenshot scaled to 704 px wide, with the remaining height filled with the page
background, so nothing is cropped or stretched. It stays sharp on high-density
screens when a theme directory shows it around 350 px wide.

## Changelog

**1.0.0**

- First public release.
- Story system built on category pages and child pages, with a demo fallback.
- Three home layouts, seven section types, four navigation styles, six page templates.

## License

Theme code: MIT. Photos: Pexels license. See `LICENSE`.
