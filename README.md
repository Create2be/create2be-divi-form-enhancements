# Create2be – Divi Form Enhancements

**[⬇ Download the plugin (ZIP)](https://github.com/Create2be/create2be-divi-form-enhancements/releases/latest/download/create2be-divi-form-enhancements.zip)** — do not use the green **Code** button, which does not provide an installable version.

Improves how errors are displayed in Divi contact forms, in English, French and Dutch.

**Version** 1.0.2 · **WordPress** 6.4 or later · **PHP** 7.4 or later · **Divi**

## Installation

1. Download the ZIP with the link above.
2. In WordPress, go to **Plugins → Add Plugin → Upload Plugin**.
3. Select the ZIP, install it, then activate the plugin.

Do not use GitHub's **Code → Download ZIP** button: the folder it contains has a different name, and WordPress would install it as a separate plugin.

To update, upload the new ZIP over the previous version. WordPress does not announce new versions: use **Watch → Custom → Releases** on GitHub to be notified.

## Background

When a Divi form is incomplete, the fields to correct are listed above the form. This plugin places a message below each field concerned, where the correction is needed.

## Features

- Message below each field: required, invalid email address, or value to check.
- Short summary above the form, replacing the list of fields.
- `aria-invalid` and `aria-describedby` attributes, which link each error to its field for screen readers.
- Alignment of checkboxes and radio buttons whose label spans several lines.
- Consistent error colors.

Messages follow the page language. English is used for any language other than French and Dutch.

The plugin only changes the display: validation, sending and submitted data are still handled by Divi. It has no settings, stores nothing in the database and calls no external service.

## Limitations

- Checkboxes and radio buttons do not get an individual message.
- Forms added after the page has loaded, for example by a script, are not supported.
- Styles and script are loaded on all Divi pages, to cover forms placed in the Theme Builder.
- The plugin does not configure SMTP or spam protection.

## Recommended checks

After installation, clear the caches, then test an empty form, an invalid email address, a missing consent and an actual submission, on desktop and mobile.

The version history is in [readme.txt](readme.txt) (in French).

## Automated tests

[GitHub Actions](https://github.com/Create2be/create2be-divi-form-enhancements/actions) tests the plugin every week, and on every code change, with the current version of WordPress, as well as with the upcoming version of WordPress. Divi is a commercial product and is not part of these tests: try the plugin on a staging site first, and again after every major Divi update.

## License

[GPL v2 or later](LICENSE). Provided without warranty.

Developed by [Create2be](https://create2.be). Independent project, not affiliated with Elegant Themes.
