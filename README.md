# Floating Social Links

Display links from the Social Media Follow module in a floating sidebar.

Shows configured ps_socialfollow URLs as a fixed slide-out social sidebar. The existing ten networks are preserved; the module adds no tracking SDK.

| | |
| --- | --- |
| Module | `jooim_socialfloat` |
| Source version | `1.00.00` |
| Target platforms | PrestaShop 8.x and 9.x; staging validation required |
| Author | JOO INTERNET MEDIA LTD |

## Features and scope

actionFrontControllerSetMedia loads local CSS. displayBeforeBodyClosingTag or displayFooter renders the sidebar once. getSocialLinks reads BLOCKSOCIAL_* per-language/fallback URLs, validates HTTP(S) without credentials and assigns escaped template data. Footer attribution uses the common manager.

## Requirements and compatibility

Use a PHP version supported by your selected PrestaShop release. The full PHP/core version matrix has not been certified. No API credentials. Configure only public HTTP(S) social profile URLs through ps_socialfollow.

## Installation

1. Back up shop files/database and use staging first.
2. Download an approved installation ZIP and its SHA256 from the release assets.
3. Verify the checksum and upload the ZIP through Module Manager.
4. Install and select the intended shop before configuration.
5. Test the module’s actual workflow and theme hooks before production.

Do not install GitHub’s automatic **Source code ZIP**. The archive must contain one `jooim_socialfloat/` root with its module entry point.

## Configuration and usage

Legacy NAJSOCIALFLOAT_TOP default 35 (integer 5–90 percent) and NAJSOCIALFLOAT_HIDE_MOBILE default 1 are intentionally retained across the renamed identity. Social URLs remain in BLOCKSOCIAL_FACEBOOK/INSTAGRAM/YOUTUBE/TIKTOK/LINKEDIN/PINTEREST/TWITTER/VIMEO/RSS/DISCORD, configured in ps_socialfollow. New JOOIM_SOCIALFLOAT_UPDATE stores read-only GitHub check metadata. No merchant URL is migrated or overwritten.

Disable the old `najsocialfloat` before installing this renamed module. Existing preferences and `ps_socialfollow` URLs are retained. Never enable both identities together.

## Languages

English source uses the module’s existing PrestaShop translation mechanism. Bundled language coverage varies by module and installed shop languages. Belgian locales use French/Dutch/German variants; Canadian locales use English/French variants. New wording may use English fallback where a locale is incomplete. Native-speaker review is not claimed.

## Troubleshooting and known limitations

Real PrestaShop installation, theme hooks, touch behavior and migration from an installed najsocialfloat require staging. Invalid/unsafe URLs are omitted. Mobile hide behavior uses the original 767px breakpoint.

Check the selected shop, configured credentials/options, assigned hooks, PHP extensions and PrestaShop cache first. Redact access URLs, secrets and customer data before sharing diagnostic output.

## Updates, uninstall and recovery

Apply reviewed installation packages on staging, retain a backup and recheck hooks/translations afterward. Source versions and existing releases are independent for each module. No automatic release or remote installation is performed.

Retains legacy preferences and ps_socialfollow URLs. Disable najsocialfloat before installing the new module; never run both identities together. Rollback disables the new module and re-enables the old files/configuration.

For rollback, restore matching module files and the corresponding configuration/database backup when necessary.

## License and support

See [LICENSE](LICENSE) for the actual terms. This is Joobox Module License 1.0, a custom MIT-derived license with mandatory frontend attribution, not the standard MIT License.

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://support.joobox.eu) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_socialfloat)
