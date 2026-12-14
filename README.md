# arThemes

A small collection of editorial themes for **WordPress** and **Blogger**, focused on strong typography, high-contrast layouts, and magazine-style content discovery.

## Included themes

| Platform | Theme | Description |
| --- | --- | --- |
| WordPress | [Barbel Editorial](wordpress/barbel-editorial/) | A high-contrast editorial theme with magazine-style front-page sections, responsive layouts, a Customizer, and multiple navigation areas. |
| Blogger | [ScrapIronX](Blogger/Saldana_v1.xml) | A dark editorial Blogger prototype with orange accents, post feeds, a three-column layout, and threaded comments. |

## WordPress: Barbel Editorial

![Barbel Editorial theme preview](wordpress/barbel-editorial/screenshot.png)

### Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer
- Posts and images for the best front-page layout

### Installation

**WordPress admin:**

1. Create a ZIP archive containing the `wordpress/barbel-editorial` folder.
2. In WordPress, open **Appearance > Themes > Add New > Upload Theme**.
3. Upload the ZIP file and activate **Barbel Editorial**.

**Manual FTP or SSH:**

```sh
git clone https://github.com/mynameisreyx/arThemes.git
cp -R arThemes/wordpress/barbel-editorial /path/to/wordpress/wp-content/themes/
```

Activate the theme under **Appearance > Themes**.

### Setup

- Assign menus to the Primary and footer locations under **Appearance > Menus**.
- Customize issue labels, masthead copy, showcase content, newsletter text, and footer copy under **Appearance > Customize > Barbel Editorial**.
- The front page uses the newest sticky post (or newest post) as the lead story and the remaining posts as recent dispatches.
- Add posts and set featured images for the lead, cards, and showcase sections.
- The theme loads Newsreader, Plus Jakarta Sans, and Space Grotesk from Google Fonts.

### Theme structure

```text
wordpress/barbel-editorial/
├── assets/
│   ├── css/        # Main and editor styles
│   └── js/         # Front-end interactions
├── inc/            # Customizer, icons, and template tags
├── template-parts/ # Front-page and content components
├── functions.php   # Theme setup and asset loading
├── front-page.php  # Editorial front-page layout
└── style.css       # Theme metadata
```

## Blogger: ScrapIronX

This is a prototype Blogger XML template named **ScrapIronX — Independent Blogger Theme Prototype** (version 0.2).

### Installation

1. Download `Blogger/Saldana_v1.xml`.
2. In Blogger, open **Theme > Backup / Restore > Upload**.
3. Choose the XML file and confirm the import.
4. Review widgets and layout settings before publishing.

### Before publishing

The template contains sample owner/integration values in the XML header. Before using it publicly:

- Replace or remove the Google Analytics measurement ID.
- Replace or remove the existing Google AdSense publisher/client ID.
- Review social links, profile details, and any other site-specific content.
- Back up the current Blogger theme before importing.

## Repository structure

```text
.
├── Blogger/
│   └── Saldana_v1.xml
└── wordpress/
    └── barbel-editorial/
```

## License

Barbel Editorial declares **GNU General Public License v2 or later** in its WordPress theme metadata. The Blogger template does not currently declare a repository-wide license. Check individual files and obtain permission before reuse if a license is not provided.
