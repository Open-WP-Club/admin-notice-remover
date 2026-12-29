<?php

/**
 * Plugin Name: Admin Notice Remover
 * Tested up to: 7.1.4
 * Description: Removes specific admin notices from WordPress admin panel
 * Version: 1.1.1
 * Author: OpenWPClub
 * Author URI: https://openwpclub.com/
 * License: GPL-2.0-or-later
 * Plugin URI: https://github.com/Open-WP-Club/admin-notice-remover
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.8
 * Requires PHP: 8.2
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Hides the notices listed in notices-config.php.
 *
 * Each entry names a notice by 'class', 'id' or 'data-notice' and, with
 * 'content_partial', by text it contains: all given parts must match.
 * Entries without text are hidden with CSS before the page is drawn; entries
 * with text are removed by a small script once they appear. The page HTML
 * itself is never rewritten.
 */
class Admin_Notice_Remover
{
    private $notices_to_remove = array();

    public function __construct()
    {
        $config_file = __DIR__ . '/notices-config.php';
        $notices = file_exists($config_file) ? include $config_file : array();
        $this->notices_to_remove = is_array($notices) ? array_values(array_filter($notices, 'is_array')) : array();

        add_action('admin_head', array($this, 'print_styles'));
        add_action('admin_footer', array($this, 'print_script'));
    }

    /**
     * CSS selector of an entry, or '' when it names no element.
     */
    private static function selector(array $notice)
    {
        $selector = '';
        if (!empty($notice['id'])) {
            $selector .= '#' . self::css_ident($notice['id']);
        }
        // Part of the class attribute, as in earlier versions: "themeisle"
        // also matches "themeisle-sale".
        if (!empty($notice['class']) && self::css_ident($notice['class']) !== '') {
            $selector .= '[class*="' . self::css_ident($notice['class']) . '"]';
        }
        if (!empty($notice['data-notice']) && self::css_ident($notice['data-notice']) !== '') {
            $selector .= '[data-notice="' . self::css_ident($notice['data-notice']) . '"]';
        }
        return $selector;
    }

    private static function css_ident($value)
    {
        return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $value);
    }

    public function print_styles()
    {
        $selectors = array();
        foreach ($this->notices_to_remove as $notice) {
            $selector = self::selector($notice);
            if ($selector !== '' && empty($notice['content_partial'])) {
                $selectors[] = $selector;
            }
        }
        if ($selectors) {
            // Selectors are built from letters, digits, "-" and "_" only; HTML
            // escaping would turn their quotes into entities CSS cannot read.
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            echo '<style id="admin-notice-remover">' . implode(',', $selectors) . '{display:none!important}</style>' . "\n";
        }
    }

    public function print_script()
    {
        $rules = array();
        foreach ($this->notices_to_remove as $notice) {
            if (empty($notice['content_partial'])) {
                continue;
            }
            $rules[] = array(
                // Without a selector, only notice boxes are searched.
                'selector' => self::selector($notice) ?: '.notice, .update-nag, .updated, .error',
                'text' => (string) $notice['content_partial'],
            );
        }
        if (!$rules) {
            return;
        }
        ?>
        <script id="admin-notice-remover">
        (function () {
            var rules = <?php echo wp_json_encode($rules); ?>;
            function sweep(root) {
                rules.forEach(function (rule) {
                    root.querySelectorAll(rule.selector).forEach(function (el) {
                        if (el.outerHTML.indexOf(rule.text) !== -1) {
                            el.remove();
                        }
                    });
                });
            }
            sweep(document);
            // Some notices are added or moved by scripts after the page loads.
            var queued = false;
            new MutationObserver(function () {
                if (queued) return;
                queued = true;
                requestAnimationFrame(function () { queued = false; sweep(document); });
            }).observe(document.body, { childList: true, subtree: true });
        })();
        </script>
        <?php
    }
}

// Initialize the plugin
if (is_admin()) {
    $admin_notice_remover = new Admin_Notice_Remover();
}
