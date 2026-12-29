# WP Accessibility Day Theme

This theme is used for WordPress Accessibility Day events. Version 1.0 (untagged) was used for 2020.wpaccessibility.day. Version 2.0, used for the 2022 event, featured improvements but not a complete redesign. The current Version 3.0 was used for the 2023 event and will be used for future WordPress Accessibility Day events.

Version 3.0 was designed by Ryan Bracey & Second Melody.

## Registration button

Add a Shortcode block to the Entry Header CTA widget area or to a page.

```text
[wpad_registration open_text="Register now" closed_text="Notify me" closed_link="/join-our-email-list/"]
```

When **Registration open** is checked in Conference Schedule, the button uses
the **Registration URL**. The default label is “Register now”. When registration
is closed, the button appears only if both `closed_text` and `closed_link` are
set. Use a full HTTP(S) link or a path beginning with a slash relative to the
current event site. Use `[wpad_registration]` on its own to show a button only
while registration is open. A missing destination or blank label hides the link.

The setting is read when the page renders. Refresh any full-page caches after
changing it.

The tests in `tests/test-wpad-registration.php` use the WordPress test suite
with this theme active and a disposable database. They do not require the
conference plugin.

## Contributing

Fixes and enhancements for the theme are welcome and encouraged! For more information about contributing, please visit [CONTRIBUTING.md](https://github.com/wpa11yday/wpaccessibilityday/blob/main/CONTRIBUTING.md).

## Releasing

To release an update, add a new tag and release under 'Releases'. Updates can then be applied using the WordPress theme updater for each site, unless that site is configured for auto updates.
