# Roundcube Color Mode Plugin

Generic light/dark/auto color mode preferences for Roundcube skins.

This plugin adds a user preference for skins that advertise dark mode support.
Users can choose:

- `Light`
- `Dark`
- `Auto`, which follows the browser or operating-system color scheme

The plugin is intentionally skin-agnostic. It does not ship a theme and does not
rewrite skin CSS. Instead, it provides a common `color_mode` preference that
skins can consume.

## Requirements

- Roundcube with plugin support
- A skin that declares `dark_mode_support` in its `meta.json`

## Installation

Copy this repository into your Roundcube `plugins/` directory as `color_mode`:

```text
roundcube/
  plugins/
    color_mode/
      color_mode.php
      color_mode.js
      localization/
      README.md
```

Enable it in your Roundcube config:

```php
$config['plugins'][] = 'color_mode';
```

## Skin Support

The active skin must advertise color mode support in `skins/<skin>/meta.json`:

```json
{
  "config": {
    "dark_mode_support": true
  }
}
```

When the active skin has `dark_mode_support: true`, the plugin renders:

```text
Settings > Preferences > User Interface > Skin > Color mode
```

## Preference Value

The saved user preference is `color_mode`.

Valid values:

- `light`
- `dark`
- `auto`

If no value has been saved, the plugin defaults to `auto`.

Admins can set a default in Roundcube config:

```php
$config['color_mode'] = 'auto';
```

Admins can also force the setting and hide it from user preferences:

```php
$config['color_mode'] = 'dark';
$config['dont_override'][] = 'color_mode';
```

## How Skins Use It

Skins can read the value in templates:

```html
<roundcube:var name="config:color_mode" />
```

For example, a skin can add an early script before stylesheet loading:

```html
<script>
try {
  (function(mode) {
    mode = mode || 'auto';

    var media = window.matchMedia
      ? window.matchMedia('(prefers-color-scheme: dark)')
      : {matches: false};

    var dark = mode == 'dark' || (mode == 'auto' && media.matches);

    document.documentElement.className += dark ? ' dark-mode' : ' light-mode';
  })('<roundcube:var name="config:color_mode" />');
} catch (e) { }
</script>
```

Then scope skin CSS to those classes:

```css
html.dark-mode body {
  color: #e6e8ea;
  background: #111417;
}
```

## Elastic Compatibility

Roundcube's Elastic skin already has dark mode behavior based on a `colorMode`
cookie. This plugin also exposes `rcmail.env.color_mode` and writes that cookie:

- `light` writes `colorMode=light`
- `dark` writes `colorMode=dark`
- `auto` clears the cookie so Elastic can follow system settings

The helper JavaScript only acts when `rcmail.env.dark_mode_support` is true.

## Localization

The plugin ships localization files in:

- Czech (`cs_CZ`)
- Dutch (`nl_NL`)
- English (`en_US`)
- French (`fr_FR`)
- German (`de_DE`)
- Italian (`it_IT`)
- Japanese (`ja_JP`)
- Polish (`pl_PL`)
- Portuguese, Brazil (`pt_BR`)
- Russian (`ru_RU`)
- Simplified Chinese (`zh_CN`)
- Spanish (`es_ES`)
- Swedish (`sv_SE`)
- Turkish (`tr_TR`)
- Ukrainian (`uk_UA`)

Additional translations can be added as standard Roundcube plugin localization
files.

## Troubleshooting

### The setting does not appear

Check the active skin's `meta.json`. It must include:

```json
{
  "config": {
    "dark_mode_support": true
  }
}
```

Also confirm the plugin is enabled:

```php
$config['plugins'][] = 'color_mode';
```

### The setting appears but the skin does not change

The plugin saves and exposes the preference, but the skin still needs CSS and
template support for light/dark rendering. Confirm the skin reads
`config:color_mode` or responds to the `colorMode` cookie.

### The setting is hidden

Check whether `color_mode` is listed in `dont_override`:

```php
$config['dont_override'][] = 'color_mode';
```

That is valid for admin-forced deployments, but users will not see the
preference.

## License

MIT. See [LICENSE](LICENSE).
