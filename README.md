# Utopia Value Business Valuation Calculator (WordPress plugin)

Free WordPress.org plugin that embeds the Utopia Value indicative business valuation calculator (`https://utopiavalue.co/embed`) via the `[utopia_value_calculator]` shortcode or the **Utopia Value Calculator** block.

- Plugin source: `utopia-value-calculator/`
- Submission steps: `SUBMISSION_GUIDE.md`
- Tests (not shipped in the zip): `tests/run-tests.php` with WordPress mocks in `tests/wp-mocks.php`

## Usage

```
[utopia_value_calculator]
[utopia_value_calculator currency="AUD" theme="light" height="720"]
[utopia_value_calculator currency="GBP" industry="retail" theme="dark"]
[utopia_value_calculator show_attribution="yes"]
```

Attributes: `currency` (52 ISO codes supported by the live embed), `industry` (15 slugs), `theme` (`light` or `dark`; the embed has no `auto`), `height` (400-1600, default 820), `show_attribution` (`yes`/`no`, default `no`). Empty attributes inherit Settings > Utopia Value.

## Tests

```bash
php tests/run-tests.php
```

## Build the zip

```bash
zip -r -X utopia-value-calculator-1.0.0.zip utopia-value-calculator -x '*/.*'
```

## Live embed facts (verified 24 Dec 2026)

- `/embed` is the iframe target (307 to `/embed?currency=USD&industry=hospitality&theme=light`), `/widget` is the generator page.
- `/embed` sends `Content-Security-Policy: frame-ancestors *` and no `X-Frame-Options`, so third-party sites can frame it.
- Supported query parameters: `currency`, `industry`, `theme`.

License: GPLv2 or later.
