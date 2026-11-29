# MenuRoom Lunch Budget

Compare restaurant and packed lunches using your own prices. No account, API or external requests.

Related project: [MenuRoom — restaurant menus and lunch inspiration](https://menuroom.com/). This is a standalone utility, not a private backend client.

## Install

Download the ZIP from [Releases](https://github.com/oden-wq/menuroom-lunch-budget-wordpress/releases/latest). In WordPress use **Plugins → Add New → Upload Plugin**, upload the ZIP and activate it. Add a Shortcode block containing:

```text
[menuroom_lunch_budget]
```

Optional attribution, off by default:

```text
[menuroom_lunch_budget show_link="yes"]
```

Enter all prices in the same currency, including drinks and fees you want to compare. This does not retrieve menus or exchange rates.

## Privacy and limits

- No outgoing API calls, third-party scripts, cookies, browser storage or database writes.
- Inputs and results exist only in the current browser page. Reloading resets them. Downloaded files stay on the visitor's device until shared.
- Ordinary WordPress/site logs and other plugins are outside this plugin's control.
- Multiple shortcode instances are independent. JavaScript required; keyboard and narrow layouts supported.
- WordPress 6.5+ and PHP 7.4+. Current release verification is recorded in [docs/verification.md](docs/verification.md).
- A GitHub release does **not** mean the plugin has been accepted into the WordPress.org directory.

## Preview

[Watch the short recorded WordPress demonstration (MP4)](https://github.com/oden-wq/menuroom-lunch-budget-wordpress/releases/download/v1.0.1/demo.mp4). It shows real input changes, calculation and light/dark mode.

![Desktop calculator](docs/desktop-light.png)

![Mobile calculator in dark mode](docs/mobile-dark.png)

## Build

Run `python3 scripts/build.py`. The ZIP contains only the PHP entrypoint, uninstall guard, readme, license and local assets with readable file permissions. Development files and screenshots are excluded.

MIT licensed. No existing private service code is included.
