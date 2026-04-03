=== Honeypot for Elementor Forms ===
Contributors: creativehassan
Tags: elementor, honeypot, spam protection, anti-spam, forms
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight honeypot anti-spam protection for Elementor Pro forms. No captchas, no API keys — just invisible trap fields that catch bots.

== Description ==

**Honeypot for Elementor Forms** adds invisible honeypot fields to every Elementor Pro form on your site. Bots that fill hidden fields or skip JavaScript are automatically blocked — real users are never affected.

= How It Works =

1. JavaScript injects two hidden fields into every Elementor form:
   * A **trap field** positioned off-screen — bots fill it, humans don't see it.
   * A **verification field** with a random name and value — proves JavaScript executed.
2. On form submission, the server checks:
   * The trap field must be **present and empty**.
   * The verification field must **exist**.
3. If either check fails, the submission is rejected as spam.

= Key Features =

* **Zero configuration** — activate and it works immediately.
* **No captchas** — nothing for your users to solve.
* **No external services** — no API keys, no third-party requests, no cookies.
* **Elementor-only** — purpose-built for Elementor Pro forms, nothing extra.
* **Lightweight** — under 5 KB total, vanilla JavaScript (no jQuery dependency).
* **MutationObserver** — catches dynamically loaded forms (popups, AJAX content).
* **Clean uninstall** — removes all options on deletion.

= Requirements =

* WordPress 5.8 or higher
* PHP 7.4 or higher
* Elementor Pro (any version with the Forms widget)

== Installation ==

1. Upload the `honeypot-for-elementor` folder to `/wp-content/plugins/`.
2. Activate the plugin through **Plugins → Installed Plugins**.
3. That's it — all Elementor Pro forms are now protected.

== Frequently Asked Questions ==

= Does this require Elementor Pro? =

Yes. The plugin hooks into Elementor Pro's form validation system. The free version of Elementor does not include the Forms widget.

= Will this conflict with WP Armour or other honeypot plugins? =

No. This plugin uses its own unique field names and only targets Elementor forms. It won't interfere with other anti-spam solutions.

= Can bots bypass honeypot protection? =

Sophisticated bots with JavaScript execution can potentially bypass any honeypot. For high-security forms, consider combining this with an image captcha plugin.

= Does it work with Elementor popups? =

Yes. The plugin uses a MutationObserver to detect dynamically loaded forms, including those inside Elementor popups.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release — activate and all Elementor Pro forms gain honeypot protection.
