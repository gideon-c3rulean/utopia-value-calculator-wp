=== Utopia Value Business Valuation Calculator ===
Contributors: utopiacapital
Tags: business valuation, calculator, valuation, embed, shortcode
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed the free Utopia Value indicative business valuation calculator on any page or post with a shortcode or a block.

== Description ==

Utopia Value Business Valuation Calculator adds the free Utopia Value calculator to your WordPress site. Visitors choose an industry and currency, enter annual revenue and annual profit or EBITDA, and see an indicative valuation range. No account or email is required.

Add it with the **Utopia Value Calculator** block in the block editor, or with the shortcode:

`[utopia_value_calculator]`

**Features**

* Shortcode and block, both rendered on the server with the same code.
* Default currency, industry, theme (light or dark) and height, set under Settings > Utopia Value.
* Per-page overrides through shortcode attributes or block settings.
* Responsive layout: the calculator fills the available width up to 600 pixels and loads lazily.
* Optional "Powered by Utopia Value" link below the calculator. It is off by default and only appears if you turn it on.
* No tracking or telemetry is added by this plugin.

Shortcode attributes (all optional):

* `currency`: one of the 52 currencies supported by the calculator, for example USD, AUD, GBP, EUR, NZD or CAD.
* `industry`: software, ecommerce, professional_services, healthcare, manufacturing, construction, retail, hospitality, logistics, agriculture, real_estate, education, media, financial_services or other.
* `theme`: light or dark.
* `height`: iframe height in pixels, from 400 to 1600 (default 820, which fits the calculator on desktop and mobile, including after a result is shown).
* `show_attribution`: yes or no (default no).

Examples:

`[utopia_value_calculator currency="AUD" theme="light" height="720"]`

`[utopia_value_calculator currency="GBP" industry="retail" theme="dark"]`

Invalid attribute values are ignored and the saved default is used instead.

The calculator gives an indicative range based on the figures entered. It is not a formal valuation and not financial, legal or taxation advice.

The embedded calculator is provided by Utopia Value (https://utopiavalue.co) and loads from that service. See "External services" below.

== Installation ==

1. Upload the `utopia-value-calculator` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen in WordPress.
2. Activate the plugin through the Plugins screen.
3. Optionally set defaults under Settings > Utopia Value.
4. Add the **Utopia Value Calculator** block to a page or post, or insert `[utopia_value_calculator]`.

== Frequently Asked Questions ==

= Does the plugin need an API key or account? =

No. The calculator is free to embed and visitors do not need an account.

= Can I change the currency, industry, theme or height? =

Yes. Set defaults under Settings > Utopia Value, or override them on a single page with shortcode attributes or the block settings in the sidebar.

= Is a "Powered by Utopia Value" link added to my site? =

Not by this plugin unless you opt in, either with the checkbox under Settings > Utopia Value or with `show_attribution="yes"`. The calculator itself, which is loaded from utopiavalue.co inside the frame, displays its own small "Powered by Utopia Value" link.

= Does this plugin collect data from my visitors? =

The plugin itself stores only its settings in your WordPress database and sends nothing. When a page containing the calculator is viewed, the visitor's browser loads the calculator from utopiavalue.co. See "External services" below.

= Is the result a formal valuation? =

No. It is an indicative range based on self-reported figures and industry benchmarks, and it is not a formal valuation.

== External services ==

This plugin embeds the Utopia Value indicative business valuation calculator, a service provided by Utopia Capital and hosted at https://utopiavalue.co.

It is used to display the calculator on pages where you add the shortcode or block. When a visitor views such a page, the visitor's browser requests the calculator page from https://utopiavalue.co/embed. That request includes the configured default currency, industry and theme in the URL, plus the technical information any web request carries, such as the visitor's IP address, browser user agent and the referring page. Figures the visitor types into the calculator are processed in the visitor's browser. The calculator page also loads fonts from Google Fonts (fonts.googleapis.com and fonts.gstatic.com) and loads a hosting analytics script served by utopiavalue.co. The plugin does not send any data from your WordPress server to Utopia Value and does not add tracking of its own.

This service is provided by Utopia Value: website https://utopiavalue.co, terms of service https://utopiavalue.co/terms, privacy policy https://utopiavalue.co/privacy.

== Changelog ==

= 1.0.0 =
* Initial release: shortcode, block, settings page and optional attribution link.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
