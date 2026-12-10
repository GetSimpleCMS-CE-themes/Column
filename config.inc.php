<?php
/**
 * Column - theme settings and demo content
 *
 * The stories on the home page come from real pages when they exist: child
 * pages of the category pages listed below. Until then the demo list at the
 * bottom of this file fills the page, so a fresh install is never empty.
 *
 * @package Column
 */

return [

    /* ------------------------------------------------------------- colour */
    'theme' => [
        'mode'   => 'light',
        'radius' => 4,
    ],

    'color_mode' => 'auto',
    'nav_style'  => 'classic',
    'container'  => 'default',

    'palette' => [
        'light' => [
            'bg'         => '#fbf8f3',
            'surface'    => '#f1ece2',
            'ink'        => '#17140f',
            'muted'      => '#6b6357',
            'accent'     => '#c0402b',
            'accent_ink' => '#ffffff',
            'line'       => '#e2dbcd',
        ],
        'dark' => [
            'bg'         => '#14110d',
            'surface'    => '#1c1813',
            'ink'        => '#f3ece1',
            'muted'      => '#a79c8b',
            'accent'     => '#e2705a',
            'accent_ink' => '#14110d',
            'line'       => '#2f2820',
        ],
    ],

    /* -------------------------------------------------------------- brand */
    'brand' => [
        'name'    => 'Column',
        'tagline' => 'Design, cities and the people who make them',
        'mark'    => 'C',
    ],

    'nav_cta' => [
        'label'   => 'Subscribe',
        'url'     => '#letter',
        'enabled' => true,
    ],

    'contact' => [
        'email'   => 'editors@column.press',
        'phone'   => '+1 802 555 0142',
        'address' => '18 Mill Street, Northfield',
        'hours'   => 'Monday to Thursday, 10:00 to 17:00',
        'map'     => 'https://www.openstreetmap.org/export/embed.html?bbox=-72.66%2C44.02%2C-72.62%2C44.05&layer=mapnik',
    ],

    'social' => [
        ['label' => 'Mastodon', 'url' => 'https://mastodon.social/'],
        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/'],
        ['label' => 'RSS', 'url' => 'sitemap.xml'],
    ],

    'footer_note' => 'An independent magazine about the built world. Four issues a year, one letter a week. Demo content, placeholder photos.',

    /* ------------------------------------------------------------ strings */
    'strings' => [
        'skip'        => 'Skip to content',
        'menu'        => 'Menu',
        'close'       => 'Close',
        'light'       => 'Switch colour mode',
        'theme_by'    => 'Column theme for GetSimple CMS CE',
        'photos_by'   => 'Demo photos from Pexels',
        'back_to_top' => 'Back to top',
        'next_step'   => 'The weekly letter',
        'page_cta'    => 'A new story every Thursday. No noise, no list building.',
        'subscribe'   => 'Subscribe',
        'read_more'   => 'Read the story',
        'all_stories' => 'All stories',
        'latest'      => 'Latest',
        'editors'     => 'Editors picks',
        'min_read'    => 'min read',
        'topics'      => 'Topics',
        'published'   => 'Published',
    ],

    /* --------------------------------------------------------- categories */
    /*
     * Each category is a normal GetSimple page. Articles are its child pages.
     * The slug below points at that page; the theme never creates pages.
     */
    'categories' => [
        ['slug' => 'design', 'name' => 'Design', 'text' => 'Objects, type and the decisions behind them.'],
        ['slug' => 'cities', 'name' => 'Cities', 'text' => 'Streets, housing and the shape of a neighbourhood.'],
        ['slug' => 'work', 'name' => 'Work', 'text' => 'Studios, workshops and how things get made.'],
        ['slug' => 'interviews', 'name' => 'Interviews', 'text' => 'Long conversations with people who build.'],
    ],

    /* --------------------------------------------------------- post images */
    /*
     * A story page can have its own photo in images/<page-slug>.jpg. When it
     * has none, the theme uses the next image from this pool.
     */
    'post_images' => [
        'images/story-2.jpg',
        'images/story-3.jpg',
        'images/story-4.jpg',
        'images/story-5.jpg',
        'images/story-6.jpg',
        'images/story-7.jpg',
        'images/story-8.jpg',
    ],

    /* ----------------------------------------------------------- sections */
    'sections' => [
        [
            'type'  => 'hero',
            'eyebrow' => 'Issue 14 · Winter',
            'title' => "A magazine about\nwhat gets built,\nand why.",
            'lead'  => 'Essays, reporting and long conversations about design, cities and the people who make them. Printed twice a year, published here every Thursday.',
            'buttons' => [
                ['label' => 'Read the latest issue', 'url' => '#stories', 'style' => 'primary'],
                ['label' => 'Subscribe to the letter', 'url' => '#letter', 'style' => 'ghost'],
            ],
            'story' => [
                'title'   => 'The library that refused to be a landmark',
                'excerpt' => 'A small town in Vermont spent eleven years arguing about a building. What they got in the end is quieter, cheaper and much more useful than the renderings promised.',
                'image'   => 'images/story-1.jpg',
                'category'=> 'Cities',
                'date'    => '2026-11-28',
                'reading' => 12,
                'url'     => '',
            ],
        ],
        [
            'type'  => 'latest',
            'eyebrow' => 'Latest',
            'title' => 'This week in the magazine.',
            'lead'  => 'Four new pieces, one argument each.',
            'limit' => 6,
            'link'  => ['label' => 'All stories', 'url' => '#stories'],
        ],
        [
            'type'  => 'categories',
            'eyebrow' => 'Topics',
            'title' => 'Four ways in.',
        ],
        [
            'type'  => 'picks',
            'eyebrow' => 'Editors picks',
            'title' => 'From the archive.',
            'lead'  => 'Pieces we still argue about in the office.',
            'items' => [
                ['title' => 'The last typewriter repair shop in New England', 'category' => 'Work', 'date' => '2026-09-12', 'image' => 'images/story-4.jpg', 'url' => ''],
                ['title' => 'Why every new street looks the same', 'category' => 'Cities', 'date' => '2026-06-03', 'image' => 'images/story-5.jpg', 'url' => ''],
                ['title' => 'A chair, drawn four hundred times', 'category' => 'Design', 'date' => '2026-03-21', 'image' => 'images/story-6.jpg', 'url' => ''],
                ['title' => 'The studio that pays everyone the same', 'category' => 'Work', 'date' => '2025-12-08', 'image' => 'images/story-7.jpg', 'url' => ''],
            ],
        ],
        [
            'type'  => 'quote',
            'quote' => 'Good buildings are not photographed. They are used, argued about and slowly forgiven.',
            'name'  => 'Ruth Ellison',
            'role'  => 'Architect, interviewed in issue 13',
        ],
        [
            'type'  => 'newsletter',
            'eyebrow' => 'The weekly letter',
            'title' => 'One story, every Thursday.',
            'lead'  => 'The editors pick one piece worth your time, add what happened since, and keep it under four hundred words.',
            'label' => 'Subscribe to the letter',
            'note'  => 'No tracking, no sponsorship, unsubscribing is one click. The demo uses a mailto link.',
        ],
        [
            'type'  => 'cta',
            'eyebrow' => 'Next step',
            'title' => 'Tell us what we should be writing about.',
            'text'  => 'Pitches, corrections and arguments are all welcome. We answer every letter.',
            'label' => 'Write to the editors',
            'url'   => '',
        ],
    ],

    /* ---------------------------------------------------------- home pages */
    'homes' => [
        'magazine' => [
            [
                'type' => 'hero',
                'eyebrow' => 'Issue 14 · Winter',
                'title' => "A magazine about\nwhat gets built,\nand why.",
                'lead' => 'Essays, reporting and long conversations about design, cities and the people who make them.',
                'buttons' => [
                    ['label' => 'Read the latest issue', 'url' => '#stories', 'style' => 'primary'],
                    ['label' => 'Subscribe to the letter', 'url' => '#letter', 'style' => 'ghost'],
                ],
                'story' => [
                    'title' => 'The library that refused to be a landmark',
                    'excerpt' => 'A small town in Vermont spent eleven years arguing about a building. What they got is quieter, cheaper and much more useful than the renderings promised.',
                    'image' => 'images/story-1.jpg',
                    'category' => 'Cities',
                    'date' => '2026-11-28',
                    'reading' => 12,
                    'url' => '',
                ],
            ],
            ['type' => 'latest', 'eyebrow' => 'Latest', 'title' => 'This week in the magazine.', 'lead' => 'Four new pieces, one argument each.', 'limit' => 6],
            ['type' => 'categories', 'eyebrow' => 'Topics', 'title' => 'Four ways in.'],
            ['type' => 'picks', 'eyebrow' => 'Editors picks', 'title' => 'From the archive.', 'lead' => 'Pieces we still argue about in the office.', 'items' => [
                ['title' => 'The last typewriter repair shop in New England', 'category' => 'Work', 'date' => '2026-09-12', 'image' => 'images/story-4.jpg', 'url' => ''],
                ['title' => 'Why every new street looks the same', 'category' => 'Cities', 'date' => '2026-06-03', 'image' => 'images/story-5.jpg', 'url' => ''],
                ['title' => 'A chair, drawn four hundred times', 'category' => 'Design', 'date' => '2026-03-21', 'image' => 'images/story-6.jpg', 'url' => ''],
                ['title' => 'The studio that pays everyone the same', 'category' => 'Work', 'date' => '2025-12-08', 'image' => 'images/story-7.jpg', 'url' => ''],
            ]],
            ['type' => 'newsletter', 'eyebrow' => 'The weekly letter', 'title' => 'One story, every Thursday.', 'lead' => 'The editors pick one piece worth your time, add what happened since, and keep it under four hundred words.', 'label' => 'Subscribe to the letter', 'note' => 'No tracking, no sponsorship. The demo uses a mailto link.'],
            ['type' => 'cta', 'eyebrow' => 'Next step', 'title' => 'Tell us what we should be writing about.', 'text' => 'Pitches, corrections and arguments are all welcome.', 'label' => 'Write to the editors', 'url' => ''],
        ],

        'news' => [
            [
                'type' => 'latest',
                'eyebrow' => 'The wire',
                'title' => 'Everything published this month.',
                'lead' => 'Short reports, quick reads, the occasional correction.',
                'limit' => 9,
            ],
            ['type' => 'categories', 'eyebrow' => 'Topics', 'title' => 'Browse by section.'],
            ['type' => 'newsletter', 'eyebrow' => 'The weekly letter', 'title' => 'One story, every Thursday.', 'lead' => 'The editors pick one piece worth your time.', 'label' => 'Subscribe to the letter'],
            ['type' => 'cta', 'eyebrow' => 'Next step', 'title' => 'Got a tip?', 'text' => 'We read everything and answer most of it.', 'label' => 'Write to the editors', 'url' => ''],
        ],

        'journal' => [
            [
                'type' => 'hero',
                'layout' => 'center',
                'eyebrow' => 'A quiet issue',
                'title' => "Three stories\nabout making things\nby hand.",
                'lead' => 'No news, no rankings. Just three workshops and the people inside them.',
                'buttons' => [
                    ['label' => 'Start reading', 'url' => '#stories', 'style' => 'primary'],
                ],
            ],
            ['type' => 'picks', 'eyebrow' => 'In this issue', 'title' => 'The three pieces.', 'items' => [
                ['title' => 'The last typewriter repair shop in New England', 'category' => 'Work', 'date' => '2026-09-12', 'image' => 'images/story-4.jpg', 'url' => ''],
                ['title' => 'A chair, drawn four hundred times', 'category' => 'Design', 'date' => '2026-03-21', 'image' => 'images/story-6.jpg', 'url' => ''],
                ['title' => 'The studio that pays everyone the same', 'category' => 'Work', 'date' => '2025-12-08', 'image' => 'images/story-7.jpg', 'url' => ''],
            ]],
            ['type' => 'quote', 'quote' => 'Good buildings are not photographed. They are used, argued about and slowly forgiven.', 'name' => 'Ruth Ellison', 'role' => 'Architect, interviewed in issue 13'],
            ['type' => 'newsletter', 'eyebrow' => 'The weekly letter', 'title' => 'One story, every Thursday.', 'lead' => 'A slow letter about slow work.', 'label' => 'Subscribe to the letter'],
            ['type' => 'cta', 'eyebrow' => 'Next step', 'title' => 'Pitch us a workshop.', 'text' => 'If you make something with your hands, we want to hear about it.', 'label' => 'Write to the editors', 'url' => ''],
        ],
    ],

    /* -------------------------------------------------------- demo stories */
    /*
     * Used only while there are no articles in GetSimple yet (child pages of
     * the category pages above). Once real pages exist, this list is ignored.
     */
    'demo_posts' => [
        ['slug' => 'demo-1', 'title' => 'The library that refused to be a landmark', 'category_slug' => 'cities', 'date' => '2026-11-28', 'reading' => 12, 'image' => 'images/story-1.jpg', 'excerpt' => 'A small town in Vermont spent eleven years arguing about a building. What they got is quieter and much more useful than the renderings promised.', 'url' => ''],
        ['slug' => 'demo-2', 'title' => 'A typeface for the side of a van', 'category_slug' => 'design', 'date' => '2026-11-21', 'reading' => 6, 'image' => 'images/story-2.jpg', 'excerpt' => 'Sign painters do not care about your grid. That is exactly why their lettering survives a New England winter.', 'url' => ''],
        ['slug' => 'demo-3', 'title' => 'The bus shelter as a small public building', 'category_slug' => 'cities', 'date' => '2026-11-14', 'reading' => 8, 'image' => 'images/story-3.jpg', 'excerpt' => 'Nobody commissions a bus shelter to be good. The best ones still are, and people notice.', 'url' => ''],
        ['slug' => 'demo-4', 'title' => 'The last typewriter repair shop in New England', 'category_slug' => 'work', 'date' => '2026-09-12', 'reading' => 14, 'image' => 'images/story-4.jpg', 'excerpt' => 'Forty years of parts in labelled coffee cans, and a queue of customers who drive three hours for a ribbon.', 'url' => ''],
        ['slug' => 'demo-5', 'title' => 'Why every new street looks the same', 'category_slug' => 'cities', 'date' => '2026-06-03', 'reading' => 10, 'image' => 'images/story-5.jpg', 'excerpt' => 'The answer is not taste. It is insurance, procurement and a planning manual nobody has read since 1998.', 'url' => ''],
        ['slug' => 'demo-6', 'title' => 'A chair, drawn four hundred times', 'category_slug' => 'design', 'date' => '2026-03-21', 'reading' => 7, 'image' => 'images/story-6.jpg', 'excerpt' => 'A furniture studio keeps every wrong version. The wall of failures is the most useful thing in the building.', 'url' => ''],
        ['slug' => 'demo-7', 'title' => 'The studio that pays everyone the same', 'category_slug' => 'work', 'date' => '2025-12-08', 'reading' => 9, 'image' => 'images/story-7.jpg', 'excerpt' => 'No titles, no salary negotiation, one number. Six years in, they explain what broke and what held.', 'url' => ''],
        ['slug' => 'demo-8', 'title' => 'An interview with a bridge inspector', 'category_slug' => 'interviews', 'date' => '2026-10-02', 'reading' => 16, 'image' => 'images/story-8.jpg', 'excerpt' => 'She has looked under every bridge in the county. Most of them are fine. The interesting ones are not.', 'url' => ''],
    ],
];
