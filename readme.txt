=== Estreat NDPA Breach Clock ===
Contributors: estreatng
Tags: ndpa, nigeria, data protection, privacy, gaid 2025
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Deterministic Nigeria Data Protection Act (NDPA) 2023 72-hour WAT breach calculator and GAID 2025 CAR deadline checker shortcodes.

== Description ==

Embeds two zero-dependency, client-side compliance calculators built by Estreat Solutions Limited (Lagos, Nigeria) for Nigerian law firms, licensed DPCOs, security blogs, and corporate intranets:

* `[estreat_ndpa_breach_clock]` computes the NDPA 2023 section 40 72-hour breach notification deadline in West Africa Time (WAT, UTC+1).
* `[estreat_ndpa_car_deadline]` checks GAID 2025 Article 10(7) (31 March annual deadline) vs Article 10(8) (15-month first CAR deadline) for UHL, EHL, and OHL organisations.

Zero external API calls, zero tracking cookies, and strict WordPress escaping.

Official Estreat resources:
* Website: https://estreat.ng/
* YouTube: https://www.youtube.com/@EstreatNG
* Open-source NDPA/GAID Checklist: https://github.com/NijTeck/ndpa-gaid-2025-checklist

Regulatory notice: Estreat Solutions Limited is a software company in Lagos, Nigeria, and is not a licensed DPCO or law firm.

== Installation ==

1. Upload the `estreat-ndpa-breach-clock` folder to `/wp-content/plugins/` or install via the WordPress plugin uploader.
2. Activate the plugin in WordPress Admin.
3. Add `[estreat_ndpa_breach_clock]` or `[estreat_ndpa_car_deadline]` to any page or post.

== Changelog ==

= 1.0.0 =
* Initial release with NDPA 2023 72-hour WAT breach clock and GAID 2025 Article 10 CAR deadline shortcodes.

== Changelog ==

= 1.0.1 =
* Updated Tested up to 7.1 and aligned plugin slug and text domain.
