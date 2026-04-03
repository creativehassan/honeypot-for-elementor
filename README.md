# Honeypot for Elementor Forms

Lightweight honeypot anti-spam protection for **Elementor Pro** forms. No captchas, no API keys — just invisible trap fields that catch bots.

![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-blue?logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-GPLv2-green)

## How It Works

1. **JavaScript injects two hidden fields** into every `form.elementor-form` on the page:
   - A **trap field** (`hfe_alt`) — positioned off-screen so humans never see it, but bots fill every input they find.
   - A **verification field** with a randomly generated name and value — proves the browser executed JavaScript.

2. **On form submission**, the server validates:
   - The trap field must be **present and empty**.
   - The verification field must **exist** in the POST data.

3. If either check fails, the submission is **rejected as spam** with a configurable error message.

| Bot Behavior | Result |
|---|---|
| No JavaScript execution | Hidden fields never injected → **blocked** |
| Fills all inputs | Trap field filled → **blocked** |
| Strips hidden inputs | Verification field missing → **blocked** |
| Real human with JS | Fields injected, trap empty → **allowed** |

## Features

- **Zero configuration** — activate and it works.
- **No captchas** — nothing for users to solve.
- **No external services** — no API keys, no third-party requests, no cookies.
- **Elementor-only** — purpose-built for Elementor Pro forms.
- **Lightweight** — under 5 KB total, vanilla JavaScript (no jQuery).
- **MutationObserver** — catches dynamically loaded forms (popups, AJAX content).
- **Clean uninstall** — removes all stored options on deletion.

## Requirements

| Requirement   | Minimum |
|---------------|---------|
| WordPress     | 5.8+    |
| PHP           | 7.4+    |
| Elementor Pro | Any version with Forms widget |

## Installation

1. Upload the `honeypot-for-elementor` folder to `wp-content/plugins/`.
2. Activate from **Plugins → Installed Plugins**.
3. Done — all Elementor Pro forms are now protected.

## License

[GNU General Public License v2.0](https://www.gnu.org/licenses/gpl-2.0.html)

## Author

**Hassan Ali** — [Coresol Studio](https://coresolstudio.com)
