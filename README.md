# Quiz Maker Extended

A customised copy of the **Quiz Maker** WordPress plugin (by AYS Pro) used to create quizzes, tests and exams. It keeps the original plugin structure, and its header and text domain still identify it as Quiz Maker.

> **Status:** legacy code, published as-is. This repository is a modified fork-style copy, not the official plugin and not affiliated with or endorsed by AYS Pro. For the supported plugin, use the official release from WordPress.org or AYS Pro.

## Features (inherited from Quiz Maker)

- Build any number of quizzes and questions from the WordPress admin.
- Shortcode and Gutenberg block (`quiz/`) for embedding a quiz in a page or post.
- Widget (`widget/`) and page-builder templates for Elementor and WPBakery (`pb_templates/`).
- PDF export of results through the AYS PDF API (`includes/class-quiz-maker-pdfapi.php`), which calls an external service.
- Translations for German, Spanish, English, Persian, French, Italian, Dutch, Russian and Turkish (`languages/`).

## Installation

1. Copy this folder to `wp-content/plugins/quizmaker-extended/`.
2. Deactivate the original Quiz Maker plugin first. Both use the same text domain and similar identifiers, so running them together can conflict.
3. Activate **Quiz Maker Extended** in the WordPress admin and create a quiz under the Quiz Maker menu.

## Layout

| Path | Purpose |
| --- | --- |
| `quizmaker-extended.php` | Plugin header and bootstrap |
| `includes/` | Core classes: loader, activator, deactivator, data, integrations, PDF API |
| `admin/` | Admin screens |
| `public/` | Front-end rendering |
| `quiz/` | Block editor block |
| `widget/` | Quiz widget |
| `pb_templates/` | Elementor and WPBakery templates |
| `languages/` | `.pot`, `.po` and `.mo` translation files |

## License

GPL-2.0 or later, as stated in the plugin header and inherited from the original Quiz Maker plugin.
