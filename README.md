# Create2be – Divi Form Enhancements

**[⬇ Download the plugin (ZIP)](https://github.com/Create2be/create2be-divi-form-enhancements/releases/latest/download/create2be-divi-form-enhancements.zip)** — do not use the green **Code** button, which does not provide an installable version.

Improves how errors are displayed in Divi contact forms, in English, French and Dutch.

**Version** 1.1.0 · **WordPress** 6.4 or later · **PHP** 7.4 or later · **Divi**

## Installation

1. Download the ZIP with the link above.
2. In WordPress, go to **Plugins → Add Plugin → Upload Plugin**.
3. Select the ZIP, install it, then activate the plugin.

Do not use GitHub's **Code → Download ZIP** button: the folder it contains has a different name, and WordPress would install it as a separate plugin.

## Updates

From version 1.1.0, new versions appear in **Dashboard → Updates** like any other plugin, and in tools that rely on WordPress update data, such as MainWP. The plugin must be active.

To go from an earlier version to 1.1.0, upload the new ZIP over the previous version. With MainWP, use **Install Plugins → Upload .zip file** and select **Overwrite existing version**.

The site reads a small file attached to the latest GitHub release, when WordPress checks for updates. The plugin sends neither the site address nor any other information about the site; as with any request, GitHub sees the server's IP address. A new version can take up to 12 hours to appear: use **Check again** on the Updates page to see it sooner.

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

## Changelog

- **1.1.0**: new versions are offered in WordPress and MainWP.
- **1.0.2**: previous version.

## Automated tests

[GitHub Actions](https://github.com/Create2be/create2be-divi-form-enhancements/actions) tests the plugin every week, and on every code change, with the current version of WordPress, as well as with the upcoming version of WordPress. Divi is a commercial product and is not part of these tests: try the plugin on a staging site first, and again after every major Divi update.

## Publishing a new version

1. Change `Version` in `create2be-divi-form-enhancements.php`, and `Tested up to`, `Requires at least` or `Requires PHP` if needed. Update this README.
2. Push to `main` and wait for the tests to pass.
3. Publish a GitHub release whose tag is the bare version number. Do not mark it as a pre-release.

The release workflow then attaches the ZIP and `update.json`, which announces the version to the sites. Every site with the plugin will be offered this version: test it on a staging site first. If a release is faulty, publish a corrected version with a higher number.

## License

[GPL v2 or later](LICENSE). Provided without warranty.

Developed by [Create2be](https://create2.be). Independent project, not affiliated with Elegant Themes.
