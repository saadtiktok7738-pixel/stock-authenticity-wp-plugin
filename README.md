# stock-authenticity-wp-plugin



A quick pre-purchase check for AI-generated or recycled stock images. This repo is a WordPress plugin for editors and buyers of stock imagery, with the face search widget on the page.

> A working starting point rather than a finished product.

## Setup

- Copy the folder into `wp-content/plugins/` and activate it.
- Settings, then FaceSeek widgets: enter your referral code.
- Put a shortcode in any post or page.

```bash
# in a post or page
[face_search_widget]
```

## The embed code

```html
<script src="https://www.faceseek.online/widget.js" data-ref="YOURCODE"></script>
<p style="font:12px/1.4 sans-serif;text-align:center;margin:6px 0">Powered by <a href="https://www.faceseek.online/face-search" target="_blank" rel="noopener">FaceSeek</a> — free reverse face search</p>
```

Replace `YOURCODE` with your own referral code. Keep the "Powered by" line; it is part of the snippet.

## How it works

A single-file plugin that adds two shortcodes, `[face_search_widget]` and `[ai_detector_widget]`, plus a settings page for your referral code. Output is escaped and the code is restricted to letters, digits, dash and underscore.

## Good to know

- Some caching or security plugins strip third-party scripts from shortcodes; whitelist faceseek.online.
- Block themes and page builders may need the shortcode inside a Shortcode block.

Licence checks still belong with the agency.

Face search can be misused. Use it on your own photos or with permission, and read the service's terms. See [docs/NOTES.md](docs/NOTES.md).

## Roadmap

- Gutenberg block
- Per-page referral code override
- uninstall.php to clean up the option

## See also

Everything here runs locally; if you want a hosted search API instead, start at https://www.faceseek.online/resources#api.

## License

MIT
