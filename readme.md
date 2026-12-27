# Admin Notice Remover

## Description

Admin Notice Remover removes specific admin notices that you don't want to see in your WordPress dashboard. It never rewrites the admin page's HTML: notices named only by class, id or `data-notice` are hidden with CSS before the page is drawn, and notices that must also contain some text are removed by a small script once they appear.

## Features

- Hides notices by class, id or `data-notice` attribute
- Removes notices by class plus text they contain (both must match)
- Easy configuration through a separate config file
- Works with all types of WordPress admin notices
- Minimal performance impact

## Installation

1. Download the plugin files
2. Create a directory called `admin-notice-remover` in your `/wp-content/plugins/` directory
3. Upload the following files to the directory:
   - `admin-notice-remover.php`
   - `notices-config.php`
   - `README.md` (optional)
4. Activate the plugin through the 'Plugins' menu in WordPress

### Example Configuration

```php
return array(
    array(
        'class' => 'themeisle-sale',
        'content_partial' => 'Themeisle Black Friday Sale'
    ),
    array(
        'class' => 'update-nag',
        'content_partial' => 'Please update now'
    )
);
```

## How It Works

1. The plugin loads the notice configuration from `notices-config.php`
2. Each entry names a notice by `class` (part of the class attribute), `id` or `data-notice`, and optionally by `content_partial`, text the notice must contain. All given parts must match.
3. Entries without `content_partial` become one CSS rule printed in the admin `<head>`
4. Entries with `content_partial` are removed by a script in the admin footer, also when a notice is added or moved later

## Requirements

- WordPress 4.7 or higher
- PHP 7.0 or higher

## Frequently Asked Questions

### How do I add new notices to remove?

Edit the `notices-config.php` file and add new entries following the existing format.

### Does this affect frontend performance?

No, the plugin only runs in the WordPress admin panel.

## Troubleshooting

If a notice isn't being removed:

1. Check the notice's HTML class in your browser's inspector
2. Verify the class name in `notices-config.php`
3. Try adding some unique text from the notice as a `content_partial`

<!-- OPENWPCLUB_SPONSORS_START -->
## Open-source supporters

These companies help keep Open WP Club plugins free and maintained.

<a href="https://openwpclub.com/sponsors/"><picture><source media="(prefers-color-scheme: dark)" srcset="https://openwpclub.com/sponsorship/supporters-dark.png"><img src="https://openwpclub.com/sponsorship/supporters.png" alt="Open WP Club supporters" width="960"></picture></a>

## Sponsored placements

Clearly labelled promotional campaigns, separate from our supporters.

<a href="https://openwpclub.com/advertise/"><picture><source media="(prefers-color-scheme: dark)" srcset="https://openwpclub.com/sponsorship/repos/admin-notice-remover/campaigns-dark.png"><img src="https://openwpclub.com/sponsorship/repos/admin-notice-remover/campaigns.png" alt="Open WP Club sponsored placements" width="960"></picture></a>

[Support our work](https://openwpclub.com/sponsors/) · [Discuss a campaign](https://openwpclub.com/advertise/)
<!-- OPENWPCLUB_SPONSORS_END -->

## Contributing

Feel free to submit issues and enhancement requests on our repository.

## License

This project is licensed under the GPL v2 or later.
